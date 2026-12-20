<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RoleBasedAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_always_creates_a_user_role(): void
    {
        $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => User::ROLE_USER,
        ]);
    }

    public function test_admin_can_create_admin_and_kitchen_accounts(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));

        foreach ([User::ROLE_ADMIN, User::ROLE_KITCHEN] as $role) {
            $email = $role.'@example.com';

            $this->post(route('admin.users.store'), [
                'name' => ucfirst($role).' Staff',
                'email' => $email,
                'role' => $role,
                'password' => 'SecureStaffPass2026!',
                'password_confirmation' => 'SecureStaffPass2026!',
            ])->assertRedirect(route('admin.users.index'));

            $this->assertDatabaseHas('users', [
                'email' => $email,
                'role' => $role,
            ]);
        }
    }

    public function test_non_admin_cannot_access_staff_account_management(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_USER]))
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_kitchen_role_has_no_admin_access_and_can_view_its_dashboard(): void
    {
        $kitchenUser = User::factory()->create(['role' => User::ROLE_KITCHEN]);

        $this->actingAs($kitchenUser)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($kitchenUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('kitchen.dashboard'));

        $this->actingAs($kitchenUser)
            ->get(route('kitchen.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Kitchen/Dashboard'));
    }

    public function test_non_kitchen_roles_cannot_access_kitchen_dashboard(): void
    {
        foreach ([User::ROLE_USER, User::ROLE_ADMIN] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]))
                ->get(route('kitchen.dashboard'))
                ->assertForbidden();
        }
    }

    public function test_admin_seeder_creates_the_configured_bootstrap_admin(): void
    {
        config([
            'admin.bootstrap_admin' => [
                'name' => 'Bootstrap Admin',
                'email' => 'bootstrap-admin@example.com',
                'password' => 'A-Strong-Admin-Password-2026',
            ],
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'bootstrap-admin@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('A-Strong-Admin-Password-2026', $admin->password));
    }

    public function test_admin_seeder_is_safe_to_rerun_when_admin_credentials_are_not_configured(): void
    {
        config([
            'admin.bootstrap_admin' => [
                'name' => '',
                'email' => '',
                'password' => '',
            ],
        ]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_can_view_dashboard_with_account_statistics(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Dashboard')
                ->where('stats.total', 1)
                ->where('stats.admins', 1)
                ->has('recentUsers', 1));
    }
}
