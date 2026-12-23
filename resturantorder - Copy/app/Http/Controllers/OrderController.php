<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Branch;
use App\Models\DiningTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const MENU = [
        'smash-burger' => 'Classic Smash Burger',
        'margherita-pizza' => 'Margherita Royale',
        'nashville-chicken' => 'Nashville Hot Chicken',
        'fajita-wrap' => 'Loaded Fajita Wrap',
        'lava-cake' => 'Nutella Lava Cake',
        'mushroom-pasta' => 'Truffle Mushroom Pasta',
    ];

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'table_number' => ['required', 'integer', 'between:1,20'],
            'payment_method' => ['required', Rule::in(['cash_on_delivery', 'online_payment'])],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.id' => ['required', 'string', 'distinct', Rule::in(array_keys(self::MENU))],
            'items.*.quantity' => ['required', 'integer', 'between:1,25'],
        ]);

        $customer = auth('customers')->user();

        $order = DB::transaction(function () use ($validated, $customer) {
            $branch = Branch::query()->where('is_active', true)->orderBy('id')->lockForUpdate()->first();
            if (! $branch) {
                throw ValidationException::withMessages([
                    'items' => 'Ordering is not available until a restaurant branch is configured.',
                ]);
            }

            $table = DiningTable::query()
                ->where('branch_id', $branch->id)
                ->where('name', (string) $validated['table_number'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $table || $table->status === 'reserved') {
                throw ValidationException::withMessages([
                    'table_number' => 'This table is not available for ordering.',
                ]);
            }

            $menuItems = DB::table('menu_items')
                ->join('branch_menu_items', 'branch_menu_items.menu_item_id', '=', 'menu_items.id')
                ->where('menu_items.restaurant_id', $branch->restaurant_id)
                ->where('branch_menu_items.branch_id', $branch->id)
                ->where('branch_menu_items.is_available', true)
                ->where('menu_items.is_active', true)
                ->whereIn('menu_items.name_en', array_values(self::MENU))
                ->select([
                    'menu_items.id',
                    'menu_items.name_en',
                    'menu_items.image_path',
                    'menu_items.base_price',
                    'branch_menu_items.price_override',
                ])
                ->get()
                ->keyBy('name_en');

            $lineItems = [];
            $subtotal = 0.0;
            foreach ($validated['items'] as $cartItem) {
                $product = $menuItems->get(self::MENU[$cartItem['id']]);
                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected dishes are not currently available.',
                    ]);
                }

                $unitPrice = (float) ($product->price_override ?? $product->base_price);
                $lineTotal = round($unitPrice * $cartItem['quantity'], 2);
                $subtotal += $lineTotal;
                $lineItems[] = [
                    'menu_item_id' => $product->id,
                    'item_name' => $product->name_en,
                    'unit_price' => number_format($unitPrice, 2, '.', ''),
                    'qty' => $cartItem['quantity'],
                    'line_total' => number_format($lineTotal, 2, '.', ''),
                    'status' => 'pending',
                ];
            }

            $session = DB::table('table_sessions')
                ->where('dining_table_id', $table->id)
                ->where('status', 'open')
                ->lockForUpdate()
                ->first();

            if (! $session) {
                $sessionId = DB::table('table_sessions')->insertGetId([
                    'branch_id' => $branch->id,
                    'dining_table_id' => $table->id,
                    'session_token' => Str::random(40),
                    'guest_count' => 1,
                    'status' => 'open',
                    'opened_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $sessionId = $session->id;
            }

            $today = Carbon::today();
            $sequence = DB::table('orders')
                ->where('branch_id', $branch->id)
                ->whereBetween('placed_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])
                ->count() + 1;
            $orderNumber = sprintf('B%d-%s-%04d', $branch->id, $today->format('Ymd'), $sequence);

            $order = Order::query()->create([
                'branch_id' => $branch->id,
                'table_session_id' => $sessionId,
                'dining_table_id' => $table->id,
                'customer_id' => $customer?->id,
                'guest_name' => $customer?->name ?? $validated['name'],
                'guest_email' => $customer?->email ?? $validated['email'],
                'guest_phone' => $customer?->phone ?? $validated['phone'],
                'order_no' => $orderNumber,
                'tracking_token' => Str::random(40),
                'idempotency_key' => (string) Str::uuid(),
                'source' => 'qr',
                'status' => Order::STATUS_PENDING,
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'placed_at' => now(),
            ]);

            $order->items()->createMany($lineItems);
            $billTotal = $subtotal * (1 + ((float) $branch->vat_percent + (float) $branch->service_charge_percent) / 100);
            $billId = DB::table('bills')->insertGetId([
                'branch_id' => $branch->id,
                'table_session_id' => $sessionId,
                'bill_no' => sprintf('BL%d-%s-%04d', $branch->id, $today->format('Ymd'), $sequence),
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'vat_percent' => $branch->vat_percent,
                'vat_amount' => number_format($subtotal * (float) $branch->vat_percent / 100, 2, '.', ''),
                'service_percent' => $branch->service_charge_percent,
                'service_amount' => number_format($subtotal * (float) $branch->service_charge_percent / 100, 2, '.', ''),
                'grand_total' => number_format($billTotal, 2, '.', ''),
                'status' => 'unpaid',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('bill_orders')->insert(['bill_id' => $billId, 'order_id' => $order->id]);
            DB::table('dining_tables')->where('id', $table->id)->update([
                'status' => 'occupied',
                'updated_at' => now(),
            ]);
            $order->setAttribute('grand_total', number_format($billTotal, 2, '.', ''));

            return $order;
        });

        return redirect('/checkout')->with('order_confirmation', [
            'number' => $order->order_no,
            'total' => $order->grand_total,
            'tracking' => $order->tracking_token,
        ]);
    }
}
