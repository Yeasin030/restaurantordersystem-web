<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_checkout_saves_schema_compatible_order_items_and_unpaid_bill(): void
    {
        $this->seedOwner();
        $this->placeOrder([
            ['id' => 'smash-burger', 'quantity' => 2, 'price' => 0.01, 'title' => 'Tampered name'],
        ])->assertRedirect('/checkout')->assertSessionHas('order_confirmation');

        $order = Order::query()->with('items')->firstOrFail();

        $this->assertNull($order->customer_id);
        $this->assertSame('Taylor Guest', $order->guest_name);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame('29.98', $order->subtotal);
        $this->assertCount(1, $order->items);
        $this->assertSame('Classic Smash Burger', $order->items[0]->item_name);
        $this->assertSame(2, $order->items[0]->qty);
        $this->assertDatabaseHas('bills', ['table_session_id' => $order->table_session_id, 'status' => 'unpaid']);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_checkout_uses_database_branch_price_and_never_processes_online_payment(): void
    {
        $owner = $this->seedOwner();
        $branchId = $owner->defaultBranchId();
        $menuItemId = DB::table('menu_items')->where('name_en', 'Classic Smash Burger')->value('id');
        DB::table('branch_menu_items')
            ->where('branch_id', $branchId)
            ->where('menu_item_id', $menuItemId)
            ->update(['price_override' => '20.00']);

        $this->placeOrder([['id' => 'smash-burger', 'quantity' => 1]], 'online_payment')
            ->assertRedirect('/checkout');

        $order = Order::query()->firstOrFail();
        $this->assertSame('20.00', $order->subtotal);
        $this->assertDatabaseHas('bills', ['status' => 'unpaid', 'subtotal' => '20.00']);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_checkout_rejects_products_missing_from_the_branch_menu(): void
    {
        $this->seedOwner();

        $this->from('/checkout')->post(route('orders.store'), [
            'name' => 'Taylor Guest',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'table_number' => 4,
            'payment_method' => 'cash_on_delivery',
            'items' => [['id' => 'unlisted-product', 'quantity' => 1]],
        ])->assertRedirect('/checkout')->assertSessionHasErrors('items.0.id');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_registered_customer_is_linked_to_their_order(): void
    {
        $this->seedOwner();
        $this->post('/register', [
            'name' => 'Taylor Customer',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect('/');

        $customer = Customer::query()->where('email', 'taylor@example.com')->firstOrFail();
        $this->post(route('orders.store'), [
            'name' => 'Form Name',
            'email' => 'form@example.com',
            'phone' => '555-0102',
            'table_number' => 4,
            'payment_method' => 'cash_on_delivery',
            'items' => [['id' => 'smash-burger', 'quantity' => 1]],
        ])->assertRedirect('/checkout');

        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'guest_name' => 'Taylor Customer',
            'guest_email' => 'taylor@example.com',
        ]);
    }

    public function test_kitchen_sees_active_tenant_orders_without_guest_contact_data(): void
    {
        $owner = $this->seedOwner();
        $this->placeOrder([['id' => 'smash-burger', 'quantity' => 1]]);
        $kitchen = $this->createStaff($owner, User::ROLE_KITCHEN, 'kitchen@example.com');

        $this->actingAs($kitchen)
            ->get(route('kitchen.dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Kitchen/Dashboard')
                ->has('orders', 1)
                ->where('orders.0.items.0.item_name', 'Classic Smash Burger')
                ->where('orders.0.items.0.qty', 1)
                ->where('counts.pending', 1)
                ->missing('orders.0.guest_email')
                ->missing('orders.0.guest_phone'));
    }

    public function test_kitchen_status_updates_follow_workflow_without_closing_unpaid_bill_session(): void
    {
        $owner = $this->seedOwner();
        $this->placeOrder([['id' => 'smash-burger', 'quantity' => 1]]);
        $order = Order::query()->firstOrFail();
        $kitchen = $this->createStaff($owner, User::ROLE_KITCHEN, 'kitchen-flow@example.com');
        $this->actingAs($kitchen);

        $this->from(route('kitchen.dashboard'))
            ->patch(route('kitchen.orders.status', $order), ['status' => Order::STATUS_READY])
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_PENDING]);

        foreach ([Order::STATUS_PREPARING, Order::STATUS_READY, Order::STATUS_COMPLETED] as $status) {
            $this->from(route('kitchen.dashboard'))
                ->patch(route('kitchen.orders.status', $order), ['status' => $status])
                ->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_COMPLETED]);
        $this->assertDatabaseHas('table_sessions', ['id' => $order->table_session_id, 'status' => 'open']);
        $this->assertDatabaseHas('dining_tables', ['id' => $order->dining_table_id, 'status' => 'occupied']);
    }

    public function test_admin_order_line_uses_blade_and_can_advance_saved_orders(): void
    {
        $owner = $this->seedOwner();
        $this->placeOrder([['id' => 'smash-burger', 'quantity' => 1]]);
        $order = Order::query()->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_no)
            ->assertSee('Classic Smash Burger')
            ->assertDontSee('data-page=');

        $this->from(route('admin.orders.index'))
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_PREPARING])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_PREPARING]);
    }

    public function test_customer_cannot_update_an_order_status(): void
    {
        $this->seedOwner();
        $this->placeOrder([['id' => 'smash-burger', 'quantity' => 1]]);
        $order = Order::query()->firstOrFail();
        $customer = Customer::query()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'password' => 'password',
            'is_active' => true,
        ]);

        $this->actingAs($customer, 'customers')
            ->patch(route('kitchen.orders.status', $order), ['status' => Order::STATUS_PREPARING])
            ->assertRedirect(route('login'));
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => Order::STATUS_PENDING]);
    }

    private function placeOrder(array $items, string $paymentMethod = 'cash_on_delivery')
    {
        return $this->post(route('orders.store'), [
            'name' => 'Taylor Guest',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
            'table_number' => 4,
            'payment_method' => $paymentMethod,
            'items' => $items,
        ]);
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

    private function createStaff(User $owner, string $role, string $email): User
    {
        return User::query()->create([
            'restaurant_id' => $owner->restaurant_id,
            'branch_id' => $owner->defaultBranchId(),
            'name' => ucfirst($role).' Staff',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]);
    }
}
