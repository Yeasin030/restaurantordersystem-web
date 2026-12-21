<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();
        $branchIds = $user->accessibleBranchIds();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $monthRevenue = DB::table('payments')
            ->join('bills', 'bills.id', '=', 'payments.bill_id')
            ->whereIn('bills.branch_id', $branchIds)
            ->whereBetween('payments.paid_at', [$monthStart, $monthEnd])
            ->sum('payments.amount');

        $monthBills = DB::table('bills')
            ->whereIn('branch_id', $branchIds)
            ->whereBetween('created_at', [$monthStart, $monthEnd]);

        $revenueByDay = DB::table('payments')
            ->join('bills', 'bills.id', '=', 'payments.bill_id')
            ->whereIn('bills.branch_id', $branchIds)
            ->whereBetween('payments.paid_at', [$monthStart, $monthEnd])
            ->selectRaw('DATE(payments.paid_at) as day, SUM(payments.amount) as total')
            ->groupByRaw('DATE(payments.paid_at)')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $topDishes = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.branch_id', $branchIds)
            ->whereBetween('orders.placed_at', [$monthStart, $monthEnd])
            ->selectRaw('order_items.item_name as name, SUM(order_items.qty) as quantity, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.item_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        $restaurant = DB::table('restaurants')->where('id', $user->restaurant_id)->first();
        $defaultBranchId = $user->defaultBranchId();
        $branch = $defaultBranchId
            ? DB::table('branches')->where('id', $defaultBranchId)->first()
            : null;

        return view('admin.dashboard', [
            'restaurant' => $restaurant,
            'branch' => $branch,
            'stats' => [
                'pending' => Order::query()->whereIn('branch_id', $branchIds)
                    ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_ACCEPTED])->count(),
                'preparing' => Order::query()->whereIn('branch_id', $branchIds)
                    ->where('status', Order::STATUS_PREPARING)->count(),
                'availableTables' => DB::table('dining_tables')->whereIn('branch_id', $branchIds)
                    ->where('is_active', true)->where('status', 'available')->count(),
                'customers' => DB::table('orders')->whereIn('branch_id', $branchIds)
                    ->whereNotNull('customer_id')->distinct()->count('customer_id'),
                'staff' => DB::table('users')->where('restaurant_id', $user->restaurant_id)
                    ->whereIn('role', ['manager', 'waiter', 'kitchen', 'cashier'])
                    ->when($user->branch_id, fn ($query) => $query->where('branch_id', $user->branch_id))
                    ->where('is_active', true)->count(),
                'ordersToday' => Order::query()->whereIn('branch_id', $branchIds)
                    ->whereDate('placed_at', today())->count(),
                'monthRevenue' => $monthRevenue,
                'averageBill' => (clone $monthBills)->where('status', 'paid')->avg('grand_total') ?? 0,
            ],
            'recentOrders' => Order::query()
                ->with('diningTable:id,name')
                ->whereIn('branch_id', $branchIds)
                ->latest('placed_at')
                ->limit(5)
                ->get(),
            'topDishes' => $topDishes,
            'revenueByDay' => $revenueByDay,
        ]);
    }
}
