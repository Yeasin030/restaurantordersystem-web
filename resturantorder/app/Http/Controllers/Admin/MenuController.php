<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        $branchId = $user->defaultBranchId();

        return view('admin.menu.index', [
            'items' => DB::table('menu_items')
                ->join('categories', 'categories.id', '=', 'menu_items.category_id')
                ->join('branch_menu_items', 'branch_menu_items.menu_item_id', '=', 'menu_items.id')
                ->where('menu_items.restaurant_id', $user->restaurant_id)
                ->where('branch_menu_items.branch_id', $branchId ?? 0)
                ->whereNull('menu_items.deleted_at')
                ->select([
                    'menu_items.id',
                    'menu_items.category_id',
                    'menu_items.name_en',
                    'menu_items.description_en',
                    'menu_items.image_path',
                    'menu_items.base_price',
                    'menu_items.is_active',
                    'categories.name_en as category_name',
                    'branch_menu_items.branch_id',
                    'branch_menu_items.price_override',
                    'branch_menu_items.is_available',
                ])
                ->orderBy('categories.sort_order')
                ->orderBy('menu_items.sort_order')
                ->get(),
            'categories' => DB::table('categories')
                ->where('restaurant_id', $user->restaurant_id)
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->orderBy('sort_order')
                ->get(['id', 'name_en']),
            'currency' => DB::table('restaurants')->where('id', $user->restaurant_id)->value('currency') ?? 'BDT',
            'branchName' => DB::table('branches')->where('id', $branchId)->value('name'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $this->validated($request, $user->restaurant_id);
        $branchId = $user->defaultBranchId();
        abort_unless($branchId, 403);
        DB::transaction(function () use ($validated, $user, $branchId): void {
            $itemId = DB::table('menu_items')->insertGetId([
                'restaurant_id' => $user->restaurant_id,
                'category_id' => $validated['category_id'],
                'name_en' => $validated['name'],
                'description_en' => $validated['description'] ?? null,
                'image_path' => $validated['image_path'] ?? null,
                'base_price' => $validated['price'],
                'sort_order' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('branch_menu_items')->insert([
                'branch_id' => $branchId,
                'menu_item_id' => $itemId,
                'is_available' => $validated['is_available'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        });

        return redirect()->route('admin.menu.index')->with('status', 'Menu item added.');
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $user = $request->user();
        $record = DB::table('menu_items')
            ->where('restaurant_id', $user->restaurant_id)
            ->whereNull('deleted_at')
            ->find($item);
        abort_unless($record !== null, 404);
        $validated = $this->validated($request, $user->restaurant_id);
        $branchId = $user->defaultBranchId();
        abort_unless($branchId, 403);

        DB::transaction(function () use ($validated, $record, $branchId): void {
            DB::table('menu_items')->where('id', $record->id)->update([
                'category_id' => $validated['category_id'],
                'name_en' => $validated['name'],
                'description_en' => $validated['description'] ?? null,
                'image_path' => $validated['image_path'] ?? null,
                'updated_at' => now(),
            ]);

            DB::table('branch_menu_items')->updateOrInsert(
                ['branch_id' => $branchId, 'menu_item_id' => $record->id],
                [
                    'price_override' => $validated['price'],
                    'is_available' => $validated['is_available'],
                    'updated_at' => now(),
                ],
            );
        });

        return redirect()->route('admin.menu.index')->with('status', 'Menu item updated.');
    }

    public function destroy(Request $request, int $item): RedirectResponse
    {
        $user = $request->user();
        $record = DB::table('menu_items')
            ->where('restaurant_id', $user->restaurant_id)
            ->whereNull('deleted_at')
            ->find($item);
        abort_unless($record !== null, 404);

        DB::table('branch_menu_items')
            ->where('menu_item_id', $record->id)
            ->where('branch_id', $user->defaultBranchId() ?? 0)
            ->update(['is_available' => false, 'updated_at' => now()]);

        return redirect()->route('admin.menu.index')->with('status', 'Menu item hidden from the selected branch.');
    }

    private function validated(Request $request, int $restaurantId): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('restaurant_id', $restaurantId),
            ],
            'price' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_available' => ['sometimes', 'boolean'],
        ]) + ['is_available' => $request->boolean('is_available')];
    }
}
