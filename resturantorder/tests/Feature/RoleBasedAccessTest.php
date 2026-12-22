<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleBasedAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_staff_roles_to_their_workspaces(): void
    {
        $owner = $this->seedOwner();
        $this->post('/login', ['email' => $owner->email, 'password' => 'A-Strong-Admin-Password-2026'])
            ->assertRedirect(route('admin.dashboard'));

        auth()->logout();
        $kitchen = User::query()->create([
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $owner->defaultBranchId(),
            'name' => 'Kitchen Staff',
            'email' => 'kitchen@example.com',
            'password' => 'KitchenPassword-2026!',
            'role' => User::ROLE_KITCHEN,
            'is_active' => true,
        ]);
        $this->post('/login', ['email' => $kitchen->email, 'password' => 'KitchenPassword-2026!'])
            ->assertRedirect(route('kitchen.dashboard'));
    }

    public function test_inertia_login_navigates_owner_to_the_admin_workspace(): void
    {
        $owner = $this->seedOwner();
        $this->withHeader('X-Inertia', 'true')
            ->post('/login', ['email' => $owner->email, 'password' => 'A-Strong-Admin-Password-2026'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', route('admin.dashboard'));
    }

    public function test_inertia_login_navigates_kitchen_staff_to_the_kitchen_workspace(): void
    {
        $owner = $this->seedOwner();
        $kitchen = User::query()->create([
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $owner->defaultBranchId(),
            'name' => 'Kitchen Staff',
            'email' => 'kitchen-inertia@example.com',
            'password' => 'KitchenPassword-2026!',
            'role' => User::ROLE_KITCHEN,
            'is_active' => true,
        ]);
        $this->withHeader('X-Inertia', 'true')
            ->post('/login', ['email' => $kitchen->email, 'password' => 'KitchenPassword-2026!'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', route('kitchen.dashboard'));
    }

    public function test_customer_registration_creates_customer_model_and_authenticates_customer_guard(): void
    {
        $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'customer@example.com',
            'phone' => '555-0101',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => User::ROLE_OWNER,
        ])->assertRedirect('/');

        $this->assertAuthenticated('customers');
        $this->assertDatabaseHas('customers', ['email' => 'customer@example.com', 'phone' => '555-0101']);
        $this->assertDatabaseMissing('users', ['email' => 'customer@example.com']);
    }

    public function test_owner_can_create_branch_staff_with_schema_roles(): void
    {
        $owner = $this->seedOwner();
        $branchId = $owner->defaultBranchId();

        $this->actingAs($owner)->post(route('admin.users.store'), [
            'name' => 'Kitchen Staff',
            'email' => 'staff-kitchen@example.com',
            'role' => User::ROLE_KITCHEN,
            'branch_id' => $branchId,
            'password' => 'SecureStaffPass2026!',
            'password_confirmation' => 'SecureStaffPass2026!',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'staff-kitchen@example.com',
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $branchId,
            'role' => User::ROLE_KITCHEN,
        ]);
    }

    public function test_owner_can_render_all_admin_pages_as_blade_views(): void
    {
        $owner = $this->seedOwner();
        $this->actingAs($owner);

        foreach ([
            'admin.dashboard' => 'Dashboard',
            'admin.tables.index' => 'Manage Tables',
            'admin.orders.index' => 'Order Line',
            'admin.menu.index' => 'Manage Menu',
            'admin.inventory.index' => 'Inventory',
            'admin.users.index' => 'Staff',
        ] as $route => $heading) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($heading)
                ->assertSee('backend/css/admin.css')
                ->assertDontSee('data-page=');
        }

        $this->get(route('admin.menu.index'))->assertSee('Classic Smash Burger');
    }

    public function test_non_management_staff_cannot_access_admin_routes(): void
    {
        $owner = $this->seedOwner();
        $waiter = User::query()->create([
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $owner->defaultBranchId(),
            'name' => 'Waiter Staff',
            'email' => 'waiter@example.com',
            'password' => 'password',
            'role' => User::ROLE_WAITER,
            'is_active' => true,
        ]);

        $this->actingAs($waiter)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($waiter)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_kitchen_role_has_no_admin_access_and_can_view_its_queue(): void
    {
        $owner = $this->seedOwner();
        $kitchen = User::query()->create([
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $owner->defaultBranchId(),
            'name' => 'Kitchen Staff',
            'email' => 'kitchen-access@example.com',
            'password' => 'password',
            'role' => User::ROLE_KITCHEN,
            'is_active' => true,
        ]);

        $this->actingAs($kitchen)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($kitchen)->get(route('kitchen.dashboard'))
            ->assertOk()
            ->assertSee('backend/css/kitchen.css');
    }

    public function test_admin_seeder_provisions_tenant_and_is_idempotent(): void
    {
        $owner = $this->seedOwner();
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(User::ROLE_OWNER, $owner->refresh()->role);
        $this->assertDatabaseCount('restaurants', 1);
        $this->assertDatabaseCount('branches', 1);
        $this->assertDatabaseCount('dining_tables', 20);
        $this->assertDatabaseCount('menu_items', 6);
        $this->assertTrue(Hash::check('A-Strong-Admin-Password-2026', $owner->password));
    }

    private function seedOwner(): User
    {
        config([
            'admin.bootstrap_admin' => [
                'name' => 'Bootstrap Owner',
                'email' => 'bootstrap-owner@example.com',
                'password' => 'A-Strong-Admin-Password-2026',
            ],
        ]);
        $this->seed(AdminUserSeeder::class);

        return User::query()->where('email', 'bootstrap-owner@example.com')->firstOrFail();
    }
}
