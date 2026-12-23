<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        $branchId = $user->defaultBranchId();

        $items = $branchId
            ? DB::table('menu_items')
                ->join('categories', 'categories.id', '=', 'menu_items.category_id')
                ->leftJoin('branch_menu_items', function ($join) use ($branchId) {
                    $join->on('branch_menu_items.menu_item_id', '=', 'menu_items.id')
                        ->where('branch_menu_items.branch_id', '=', $branchId);
                })
                ->where('menu_items.restaurant_id', $user->restaurant_id)
                ->where('menu_items.is_active', true)
                ->whereNull('menu_items.deleted_at')
                ->whereNull('categories.deleted_at')
                ->select([
                    'menu_items.id',
                    'menu_items.category_id',
                    'menu_items.name_en',
                    'menu_items.description_en',
                    'menu_items.image_path',
                    'menu_items.base_price',
                    'categories.name_en as category_name',
                    'branch_menu_items.price_override',
                    DB::raw('COALESCE(branch_menu_items.is_available, 0) as is_available'),
                ])
                ->orderBy('categories.sort_order')
                ->orderBy('menu_items.sort_order')
                ->orderBy('menu_items.name_en')
                ->get()
            : collect();

        return view('admin.menu.index', [
            'items' => $items,
            'categories' => DB::table('categories')
                ->where('restaurant_id', $user->restaurant_id)
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->orderBy('sort_order')
                ->get(['id', 'name_en']),
            'branches' => DB::table('branches')
                ->whereIn('id', $user->accessibleBranchIds())
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'defaultBranchId' => $user->defaultBranchId(),
            'currency' => DB::table('restaurants')->where('id', $user->restaurant_id)->value('currency') ?? 'BDT',
            'branchName' => $branchId
                ? DB::table('branches')->where('id', $branchId)->value('name')
                : null,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        return view('admin.menu.create', [
            'categories' => DB::table('categories')
                ->where('restaurant_id', $user->restaurant_id)
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->orderBy('sort_order')
                ->get(['id', 'name_en']),
            'branches' => DB::table('branches')
                ->whereIn('id', $user->accessibleBranchIds())
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'defaultBranchId' => $user->defaultBranchId(),
            'currency' => DB::table('restaurants')->where('id', $user->restaurant_id)->value('currency') ?? 'BDT',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query
                    ->where('restaurant_id', $user->restaurant_id)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
            ],
            'new_category_name' => ['nullable', 'string', 'max:120'],
            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')->where('restaurant_id', $user->restaurant_id),
            ],
            'price' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_available' => ['sometimes', 'boolean'],
        ]);

        if (empty($validated['category_id']) && empty($validated['new_category_name'])) {
            throw ValidationException::withMessages([
                'category_id' => 'Select a category or enter a new category name.',
            ]);
        }

        abort_unless($user->accessibleBranchIds()->contains((int) $validated['branch_id']), 403);

        if (DB::table('menu_items')
            ->where('restaurant_id', $user->restaurant_id)
            ->where('name_en', $validated['name'])
            ->whereNull('deleted_at')
            ->exists()) {
            throw ValidationException::withMessages([
                'name' => 'A menu item with this name already exists.',
            ]);
        }

        DB::transaction(function () use ($validated, $user): void {
            $categoryId = $validated['category_id'] ? (int) $validated['category_id'] : null;

            if (! $categoryId) {
                $categoryId = DB::table('categories')
                    ->where('restaurant_id', $user->restaurant_id)
                    ->where('name_en', trim($validated['new_category_name']))
                    ->whereNull('deleted_at')
                    ->value('id');

                if (! $categoryId) {
                    $categoryId = DB::table('categories')->insertGetId([
                        'restaurant_id' => $user->restaurant_id,
                        'name_en' => trim($validated['new_category_name']),
                        'sort_order' => DB::table('categories')->where('restaurant_id', $user->restaurant_id)->count(),
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $menuItemId = DB::table('menu_items')->insertGetId([
                'restaurant_id' => $user->restaurant_id,
                'category_id' => $categoryId,
                'name_en' => $validated['name'],
                'description_en' => ($validated['description'] ?? null) ?: null,
                'image_path' => ($validated['image_path'] ?? null) ?: null,
                'base_price' => $validated['price'],
                'sort_order' => DB::table('menu_items')->where('restaurant_id', $user->restaurant_id)->count(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('branch_menu_items')->insert([
                'branch_id' => $validated['branch_id'],
                'menu_item_id' => $menuItemId,
                'station_id' => null,
                'price_override' => $validated['price'],
                'is_available' => (bool) ($validated['is_available'] ?? true),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('admin.menu.index')->with('status', 'Menu item added.');
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $user = $request->user();
        abort_unless(DB::table('menu_items')
            ->where('id', $item)
            ->where('restaurant_id', $user->restaurant_id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->exists(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(fn ($query) => $query
                    ->where('restaurant_id', $user->restaurant_id)
                    ->where('is_active', true)
                    ->whereNull('deleted_at')),
            ],
            'price' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_available' => ['required', 'boolean'],
        ]);

        if (DB::table('menu_items')
            ->where('restaurant_id', $user->restaurant_id)
            ->where('name_en', $validated['name'])
            ->where('id', '!=', $item)
            ->whereNull('deleted_at')
            ->exists()) {
            throw ValidationException::withMessages([
                'name' => 'A menu item with this name already exists.',
            ]);
        }

        $branchId = $user->defaultBranchId();
        abort_unless($branchId && $user->accessibleBranchIds()->contains($branchId), 403);

        DB::transaction(function () use ($validated, $item, $branchId): void {
            DB::table('menu_items')->where('id', $item)->update([
                'category_id' => $validated['category_id'],
                'name_en' => $validated['name'],
                'description_en' => ($validated['description'] ?? null) ?: null,
                'image_path' => ($validated['image_path'] ?? null) ?: null,
                'base_price' => $validated['price'],
                'updated_at' => now(),
            ]);

            DB::table('branch_menu_items')->updateOrInsert(
                ['branch_id' => $branchId, 'menu_item_id' => $item],
                [
                    'price_override' => $validated['price'],
                    'is_available' => (bool) $validated['is_available'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });

        return redirect()->route('admin.menu.index')->with('status', 'Menu item updated.');
    }

    public function destroy(Request $request, int $item): RedirectResponse
    {
        $user = $request->user();
        abort_unless(DB::table('menu_items')
            ->where('id', $item)
            ->where('restaurant_id', $user->restaurant_id)
            ->where('is_active', true)
            ->exists(), 404);

        DB::transaction(function () use ($item, $user): void {
            DB::table('menu_items')->where('id', $item)->update([
                'is_active' => false,
                'deleted_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('branch_menu_items')
                ->where('menu_item_id', $item)
                ->whereIn('branch_id', $user->accessibleBranchIds())
                ->update([
                    'is_available' => false,
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('admin.menu.index')->with('status', 'Menu item hidden.');
    }
}
