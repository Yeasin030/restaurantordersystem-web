@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="admin-page dashboard-page">
    <header class="admin-page-heading dashboard-heading">
        <div>
            <span class="admin-eyebrow">Restaurant administration</span>
            <h1>Dashboard</h1>
            <p>Welcome back, {{ auth()->user()->name }}. Here is your restaurant overview.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="admin-button">
            <i class="fas fa-user-plus"></i> Add staff
        </a>
    </header>

    <div class="dashboard-layout">
        <div class="dashboard-main-column">
            <section class="dashboard-kpis" aria-label="Restaurant operations">
                @foreach ([
                    ['Pending orders', $stats['pending'], 'fa-receipt', 'orange', route('admin.orders.index')],
                    ['Preparing', $stats['preparing'], 'fa-fire', 'green', route('admin.orders.index')],
                    ['Available tables', $stats['availableTables'], 'fa-chair', 'orange', route('admin.tables.index')],
                ] as [$label, $value, $icon, $tone, $url])
                    <a class="dashboard-kpi {{ $tone }}" href="{{ $url }}">
                        <span class="dashboard-kpi-topline">
                            <span class="dashboard-kpi-icon"><i class="fas {{ $icon }}"></i></span>
                            <small>{{ $label }}</small>
                            <i class="fas fa-external-link dashboard-kpi-mark"></i>
                        </span>
                        <strong class="dashboard-kpi-value">{{ number_format($value) }}</strong>
                        <span class="dashboard-kpi-detail">Live branch data</span>
                        <span class="dashboard-kpi-pattern" aria-hidden="true"></span>
                    </a>
                @endforeach
            </section>

            <div class="dashboard-middle-grid">
                <section class="admin-panel dashboard-revenue-panel">
                    <div class="dashboard-panel-heading">
                        <div>
                            <h2>Paid revenue</h2>
                            <p>This month</p>
                        </div>
                        <span class="dashboard-period-label"><i class="far fa-calendar"></i> {{ now()->format('F Y') }}</span>
                    </div>
                    <div class="dashboard-revenue-total">
                        <strong>{{ $restaurant?->currency ?? 'BDT' }} {{ number_format($stats['monthRevenue'], 2) }}</strong>
                        <span>Recorded payments</span>
                    </div>
                    <div class="dashboard-chart-placeholder" aria-label="Payment history for this month">
                        <div class="dashboard-chart-grid"><span></span><span></span><span></span><span></span></div>
                        @if ($revenueByDay->isEmpty())
                            <div class="dashboard-chart-empty">
                                <span><i class="fas fa-chart-column"></i></span>
                                <strong>No payments recorded yet</strong>
                                <small>Revenue appears after staff records payments.</small>
                            </div>
                        @else
                            <div class="dashboard-chart-bars">
                                @php($maxRevenue = max((float) $revenueByDay->max('total'), 1))
                                @foreach ($revenueByDay as $day => $entry)
                                    <span title="{{ $day }}: {{ number_format($entry->total, 2) }}"
                                        style="height: {{ max(5, ((float) $entry->total / $maxRevenue) * 100) }}%"></span>
                                @endforeach
                            </div>
                        @endif
                        <div class="dashboard-chart-months" aria-hidden="true">
                            <span>1</span><span>7</span><span>14</span><span>21</span><span>{{ now()->daysInMonth }}</span>
                        </div>
                    </div>
                </section>

                <section class="admin-panel dashboard-business-panel">
                    <div class="dashboard-panel-heading">
                        <div><h2>Business data</h2><p>{{ $branch?->name ?? 'Restaurant branches' }}</p></div>
                        <span class="dashboard-period-label">This month</span>
                    </div>
                    <div class="dashboard-business-metric">
                        <span class="dashboard-business-icon blue"><i class="fas fa-user-group"></i></span>
                        <span><small>Known customers</small><strong>{{ number_format($stats['customers']) }}</strong></span>
                    </div>
                    <div class="dashboard-business-metric">
                        <span class="dashboard-business-icon green"><i class="fas fa-users-gear"></i></span>
                        <span><small>Restaurant team</small><strong>{{ number_format($stats['staff']) }}</strong></span>
                        <a href="{{ route('admin.users.index') }}" aria-label="View staff"><i class="fas fa-external-link"></i></a>
                    </div>
                    <div class="dashboard-business-metric">
                        <span class="dashboard-business-icon orange"><i class="fas fa-shopping-bag"></i></span>
                        <span><small>Orders today</small><strong>{{ number_format($stats['ordersToday']) }}</strong></span>
                    </div>
                    <div class="dashboard-business-metric">
                        <span class="dashboard-business-icon green"><i class="fas fa-receipt"></i></span>
                        <span><small>Average paid bill</small><strong>{{ $restaurant?->currency ?? 'BDT' }} {{ number_format($stats['averageBill'], 2) }}</strong></span>
                    </div>
                </section>
            </div>

            <div class="dashboard-bottom-grid">
                <section class="admin-panel dashboard-activity-panel">
                    <div class="dashboard-panel-heading">
                        <div><h2>Recent orders</h2><p>Latest activity at your branch</p></div>
                        <a href="{{ route('admin.orders.index') }}" class="admin-text-link">View order line</a>
                    </div>
                    @forelse ($recentOrders as $order)
                        <div class="dashboard-activity-item">
                            <span class="dashboard-activity-avatar {{ $order->status }}">{{ mb_strtoupper(mb_substr($order->order_no, -1)) }}</span>
                            <span class="dashboard-activity-copy">
                                <strong>{{ $order->order_no }}</strong>
                                <small>Table {{ $order->diningTable?->name ?? '—' }} · {{ ucfirst($order->status) }}</small>
                            </span>
                            <time datetime="{{ $order->placed_at?->toIso8601String() }}">{{ $order->placed_at?->diffForHumans() }}</time>
                        </div>
                    @empty
                        <div class="dashboard-activity-empty">No orders have been placed yet.</div>
                    @endforelse
                </section>

                <section class="admin-panel dashboard-dishes-panel">
                    <div class="dashboard-panel-heading">
                        <div><h2>Top dishes</h2><p>Based on order item quantities this month</p></div>
                        <a href="{{ route('admin.menu.index') }}" class="admin-text-link">Manage menu</a>
                    </div>
                    <div class="dashboard-dish-list">
                        @forelse ($topDishes as $dish)
                            <div class="dashboard-dish-item">
                                <span class="dashboard-dish-icon"><i class="fas fa-utensils"></i></span>
                                <span class="dashboard-dish-copy"><strong>{{ $dish->name }}</strong><small>{{ $dish->quantity }} sold</small></span>
                                <strong class="dashboard-dish-price">{{ $restaurant?->currency ?? 'BDT' }} {{ number_format($dish->revenue, 2) }}</strong>
                            </div>
                        @empty
                            <div class="dashboard-activity-empty">Dish rankings will appear after the first order.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        <aside class="admin-panel dashboard-stores-panel">
            <div class="dashboard-panel-heading">
                <div><h2>Store</h2><p>Your restaurant workspace</p></div>
                <i class="fas fa-ellipsis"></i>
            </div>
            <a class="dashboard-store-card" href="{{ url('/') }}" target="_blank" rel="noreferrer">
                <span class="dashboard-store-cover">
                    <i class="fas fa-utensils"></i>
                    <span class="dashboard-store-status"><i></i> Storefront</span>
                </span>
                <span class="dashboard-store-info">
                    <strong>{{ $restaurant?->name ?? config('app.name') }}</strong>
                    <small>{{ $branch?->name ?? 'Restaurant branches' }}</small>
                    <span>Open storefront <i class="fas fa-external-link"></i></span>
                </span>
            </a>
            <div class="dashboard-store-note">
                <i class="fas fa-info-circle"></i>
                <span>Sales totals include recorded payments only. Online payments are not processed automatically.</span>
            </div>
        </aside>
    </div>
</div>
@endsection
