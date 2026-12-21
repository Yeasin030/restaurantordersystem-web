<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = trim((string) config('admin.bootstrap_admin.name'));
        $email = strtolower(trim((string) config('admin.bootstrap_admin.email')));
        $password = (string) config('admin.bootstrap_admin.password');

        if ($name === '' && $email === '' && $password === '' && User::where('role', User::ROLE_OWNER)->exists()) {
            $this->command?->info('A bootstrap administrator already exists; skipping admin seeding.');

            return;
        }

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || \strlen($password) < 12) {
            throw new RuntimeException(
                'Configure ADMIN_NAME, ADMIN_EMAIL, and an ADMIN_PASSWORD of at least 12 characters before seeding.',
            );
        }

        DB::transaction(function () use ($name, $email, $password): void {
            $restaurant = DB::table('restaurants')->where('name', config('admin.restaurant_name'))->first();
            $restaurantId = $restaurant?->id ?? DB::table('restaurants')->insertGetId([
                'name' => config('admin.restaurant_name'),
                'currency' => 'BDT',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $branch = DB::table('branches')
                ->where('restaurant_id', $restaurantId)
                ->where('name', config('admin.branch_name'))
                ->first();
            $branchId = $branch?->id ?? DB::table('branches')->insertGetId([
                'restaurant_id' => $restaurantId,
                'name' => config('admin.branch_name'),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $existingOwner = User::firstOrNew(['email' => $email]);

            if ($existingOwner->exists && $existingOwner->role !== User::ROLE_OWNER) {
                throw new RuntimeException('The configured bootstrap admin email already belongs to a non-owner account.');
            }

            $existingOwner->fill([
                'restaurant_id' => $restaurantId,
                'branch_id' => null,
                'name' => $name,
                'password' => $password,
                'role' => User::ROLE_OWNER,
                'is_active' => true,
            ])->save();

            $stationId = DB::table('stations')
                ->where('branch_id', $branchId)
                ->where('name', 'Main Kitchen')
                ->value('id');
            if (! $stationId) {
                $stationId = DB::table('stations')->insertGetId([
                    'branch_id' => $branchId,
                    'name' => 'Main Kitchen',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $menu = [
                ['Burgers', 'Classic Smash Burger', 'Double smashed patty, cheddar, onions, pickles and house sauce.', 14.99, '/frontend/img/menu/1.jpg'],
                ['Pizza', 'Margherita Royale', 'Tomato, mozzarella, basil and truffle oil.', 19.99, '/frontend/img/menu/2.jpg'],
                ['Chicken', 'Nashville Hot Chicken', 'Crispy chicken, Nashville spice and house pickles.', 12.99, '/frontend/img/menu/3.jpg'],
                ['Wraps', 'Loaded Fajita Wrap', 'Grilled chicken, peppers, sour cream and guacamole.', 10.99, '/frontend/img/menu/4.jpg'],
                ['Desserts', 'Nutella Lava Cake', 'Molten chocolate cake with a Nutella center.', 8.99, '/frontend/img/menu/5.jpg'],
                ['Pasta', 'Truffle Mushroom Pasta', 'Mushrooms, parmesan, truffle and thyme.', 16.99, '/frontend/img/menu/6.jpg'],
            ];

            foreach ($menu as $sortOrder => [$categoryName, $itemName, $description, $price, $image]) {
                $categoryId = DB::table('categories')
                    ->where('restaurant_id', $restaurantId)
                    ->where('name_en', $categoryName)
                    ->value('id');
                if (! $categoryId) {
                    $categoryId = DB::table('categories')->insertGetId([
                        'restaurant_id' => $restaurantId,
                        'name_en' => $categoryName,
                        'sort_order' => $sortOrder,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $menuItemId = DB::table('menu_items')
                    ->where('restaurant_id', $restaurantId)
                    ->where('name_en', $itemName)
                    ->value('id');
                if (! $menuItemId) {
                    $menuItemId = DB::table('menu_items')->insertGetId([
                        'restaurant_id' => $restaurantId,
                        'category_id' => $categoryId,
                        'name_en' => $itemName,
                        'description_en' => $description,
                        'image_path' => $image,
                        'base_price' => $price,
                        'sort_order' => $sortOrder,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $branchMenuItemExists = DB::table('branch_menu_items')
                    ->where('branch_id', $branchId)
                    ->where('menu_item_id', $menuItemId)
                    ->exists();
                if (! $branchMenuItemExists) {
                    DB::table('branch_menu_items')->insert([
                        'branch_id' => $branchId,
                        'menu_item_id' => $menuItemId,
                        'station_id' => $stationId,
                        'is_available' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            for ($tableNumber = 1; $tableNumber <= 20; $tableNumber++) {
                $tableExists = DB::table('dining_tables')
                    ->where('branch_id', $branchId)
                    ->where('name', (string) $tableNumber)
                    ->exists();
                if (! $tableExists) {
                    DB::table('dining_tables')->insert([
                        'branch_id' => $branchId,
                        'name' => (string) $tableNumber,
                        'capacity' => 4,
                        'qr_token' => Str::random(40),
                        'status' => 'available',
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
