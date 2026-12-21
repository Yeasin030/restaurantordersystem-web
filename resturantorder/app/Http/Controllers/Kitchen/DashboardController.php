<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $activeStatuses = [
            Order::STATUS_PENDING,
            Order::STATUS_PREPARING,
            Order::STATUS_READY,
        ];

        $orders = Order::query()
            ->select(['id', 'order_no', 'dining_table_id', 'status', 'subtotal', 'placed_at'])
            ->with(['items:id,order_id,item_name,qty,line_total', 'diningTable:id,name'])
            ->whereIn('branch_id', auth()->user()->accessibleBranchIds())
            ->whereIn('status', $activeStatuses)
            ->oldest('placed_at')
            ->get();

        $counts = Order::query()
            ->whereIn('branch_id', auth()->user()->accessibleBranchIds())
            ->whereIn('status', $activeStatuses)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return Inertia::render('Kitchen/Dashboard', [
            'orders' => $orders,
            'counts' => [
                'pending' => (int) $counts->get(Order::STATUS_PENDING, 0),
                'preparing' => (int) $counts->get(Order::STATUS_PREPARING, 0),
                'ready' => (int) $counts->get(Order::STATUS_READY, 0),
            ],
        ]);
    }
}
