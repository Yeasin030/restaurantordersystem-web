<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    private const UNITS = ['g', 'kg', 'ml', 'l', 'pcs'];

    public function index(): View
    {
        $user = request()->user();
        $items = DB::table('ingredients')
            ->leftJoin('branch_stocks', function ($join) use ($user) {
                $join->on('branch_stocks.ingredient_id', '=', 'ingredients.id')
                    ->whereIn('branch_stocks.branch_id', $user->accessibleBranchIds());
            })
            ->leftJoin('branches', 'branches.id', '=', 'branch_stocks.branch_id')
            ->where('ingredients.restaurant_id', $user->restaurant_id)
            ->where('ingredients.is_active', true)
            ->select([
                'ingredients.id',
                'ingredients.name',
                'ingredients.unit',
                'branch_stocks.branch_id',
                'branch_stocks.quantity',
                'branch_stocks.low_stock_threshold',
                'branches.name as branch_name',
            ])
            ->orderBy('ingredients.name')
            ->get();

        return view('admin.inventory.index', [
            'items' => $items,
            'branches' => Branch::query()->whereIn('id', $user->accessibleBranchIds())->orderBy('name')->get(['id', 'name']),
            'defaultBranchId' => $user->defaultBranchId(),
            'units' => self::UNITS,
            'summary' => [
                'items' => $items->count(),
                'low' => $items->filter(fn ($item) => (float) $item->quantity > 0
                    && (float) $item->quantity <= (float) $item->low_stock_threshold)->count(),
                'out' => $items->filter(fn ($item) => (float) $item->quantity <= 0)->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', Rule::in(self::UNITS)],
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('restaurant_id', $user->restaurant_id)],
            'quantity' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);
        abort_unless($user->accessibleBranchIds()->contains((int) $validated['branch_id']), 403);

        DB::transaction(function () use ($validated, $user): void {
            $ingredientId = DB::table('ingredients')
                ->where('restaurant_id', $user->restaurant_id)
                ->where('name', $validated['name'])
                ->value('id');

            if ($ingredientId) {
                $ingredient = DB::table('ingredients')->where('id', $ingredientId)->first();
                if ($ingredient->unit !== $validated['unit']) {
                    throw ValidationException::withMessages([
                        'unit' => 'This ingredient already exists with a different unit.',
                    ]);
                }
            } else {
                $ingredientId = DB::table('ingredients')->insertGetId([
                    'restaurant_id' => $user->restaurant_id,
                    'name' => $validated['name'],
                    'unit' => $validated['unit'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $stockExists = DB::table('branch_stocks')
                ->where('branch_id', $validated['branch_id'])
                ->where('ingredient_id', $ingredientId)
                ->exists();
            if ($stockExists) {
                throw ValidationException::withMessages([
                    'name' => 'This ingredient already has a stock record for the selected branch.',
                ]);
            }

            DB::table('branch_stocks')->insert([
                    'branch_id' => $validated['branch_id'],
                    'ingredient_id' => $ingredientId,
                    'quantity' => $validated['quantity'],
                    'low_stock_threshold' => $validated['low_stock_threshold'],
                    'updated_at' => now(),
                ]);

            if ((float) $validated['quantity'] > 0) {
                DB::table('stock_movements')->insert([
                    'branch_id' => $validated['branch_id'],
                    'ingredient_id' => $ingredientId,
                    'type' => 'purchase',
                    'quantity' => $validated['quantity'],
                    'user_id' => $user->id,
                    'note' => 'Opening stock',
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.inventory.index')->with('status', 'Inventory item saved.');
    }

    public function adjust(Request $request, int $ingredient): RedirectResponse
    {
        $user = $request->user();
        abort_unless(DB::table('ingredients')
            ->where('id', $ingredient)
            ->where('restaurant_id', $user->restaurant_id)
            ->where('is_active', true)
            ->exists(), 404);
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('restaurant_id', $user->restaurant_id)],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'direction' => ['required', Rule::in(['in', 'out'])],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        abort_unless($user->accessibleBranchIds()->contains((int) $validated['branch_id']), 403);

        DB::transaction(function () use ($validated, $user, $ingredient): void {
            $stock = DB::table('branch_stocks')
                ->where('branch_id', $validated['branch_id'])
                ->where('ingredient_id', $ingredient)
                ->lockForUpdate()
                ->first();
            abort_unless($stock !== null, 404);

            $quantity = (float) $validated['quantity'];
            $newQuantity = $validated['direction'] === 'in'
                ? (float) $stock->quantity + $quantity
                : (float) $stock->quantity - $quantity;

            if ($newQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock cannot be adjusted below zero.',
                ]);
            }

            DB::table('branch_stocks')->where('id', $stock->id)->update([
                'quantity' => $newQuantity,
                'updated_at' => now(),
            ]);
            DB::table('stock_movements')->insert([
                'branch_id' => $validated['branch_id'],
                'ingredient_id' => $ingredient,
                'type' => $validated['direction'] === 'in' ? 'purchase' : 'wastage',
                'quantity' => $validated['direction'] === 'in' ? $quantity : -$quantity,
                'user_id' => $user->id,
                'note' => $validated['note'] ?? null,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('admin.inventory.index')->with('status', 'Stock adjusted.');
    }

    public function updateThreshold(Request $request, int $ingredient): RedirectResponse
    {
        $user = $request->user();
        abort_unless(DB::table('ingredients')
            ->where('id', $ingredient)
            ->where('restaurant_id', $user->restaurant_id)
            ->where('is_active', true)
            ->exists(), 404);
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where('restaurant_id', $user->restaurant_id)],
            'low_stock_threshold' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);
        abort_unless($user->accessibleBranchIds()->contains((int) $validated['branch_id']), 403);

        $stock = DB::table('branch_stocks')
            ->where('branch_id', $validated['branch_id'])
            ->where('ingredient_id', $ingredient)
            ->first();
        abort_unless($stock !== null, 404);
        DB::table('branch_stocks')
            ->where('id', $stock->id)
            ->update([
                'low_stock_threshold' => $validated['low_stock_threshold'],
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.inventory.index')->with('status', 'Reorder threshold updated.');
    }
}
