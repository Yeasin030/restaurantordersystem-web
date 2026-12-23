<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderLineController extends Controller
{
    public function index(Request $request): View
    {
        $user = request()->user();
        $query = Order::query()
            ->select('orders.*')
            ->selectSub(
                DB::table('bill_orders')
                    ->join('bills', 'bills.id', '=', 'bill_orders.bill_id')
                    ->select('bills.grand_total')
                    ->whereColumn('bill_orders.order_id', 'orders.id')
                    ->limit(1),
                'grand_total',
            )
            ->with(['items', 'diningTable'])
            ->whereIn('orders.branch_id', $user->accessibleBranchIds());

        if ($request->filled('status') && in_array($request->input('status'), [
            Order::STATUS_PENDING, Order::STATUS_ACCEPTED, Order::STATUS_PREPARING,
            Order::STATUS_READY, Order::STATUS_SERVED, Order::STATUS_COMPLETED, Order::STATUS_CANCELLED,
        ], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search): void {
                $builder->where('order_no', 'like', '%'.$search.'%')
                    ->orWhere('guest_name', 'like', '%'.$search.'%')
                    ->orWhereHas('diningTable', fn ($tableQuery) => $tableQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        return view('admin.orders.index', [
            'orders' => $query->latest('placed_at')->get(),
            'activeOrders' => Order::query()
                ->whereIn('branch_id', $user->accessibleBranchIds())
                ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_ACCEPTED, Order::STATUS_PREPARING, Order::STATUS_READY])
                ->count(),
            'filters' => [
                'status' => $request->input('status', 'all'),
                'search' => $request->input('search', ''),
            ],
        ]);
    }
}
