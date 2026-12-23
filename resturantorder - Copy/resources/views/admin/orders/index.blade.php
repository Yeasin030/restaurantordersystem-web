@extends('layouts.admin')

@section('title', 'Order Line')
@section('breadcrumb', 'Order line')

@section('content')
@php
    $statusLabels = [
        'pending' => 'New',
        'accepted' => 'Accepted',
        'preparing' => 'Preparing',
        'ready' => 'Ready',
        'served' => 'Served',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];
@endphp
<div class="admin-page order-line-page">
    <header class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">Restaurant operations</span>
            <h1>Order Line</h1>
            <p>Review saved customer orders and follow their kitchen progress.</p>
        </div>
        <span class="admin-count">{{ $activeOrders }} active orders</span>
    </header>

    <div class="order-workspace-grid">
        <section class="order-queue-panel">
            <div class="order-queue-heading">
                <div><h2>Orders</h2><p>{{ $orders->count() }} shown</p></div>
                <span class="order-queue-live"><i></i> Saved orders</span>
            </div>
            <form method="GET" action="{{ route('admin.orders.index') }}" class="order-search-form">
                <label class="order-search">
                    <i class="fas fa-search"></i>
                    <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search order, customer or table">
                </label>
                <select class="admin-input" name="status" aria-label="Filter by status">
                    <option value="all" @selected($filters['status'] === 'all')>All orders</option>
                    @foreach ($statusLabels as $status => $label)
                        <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="admin-button admin-button-small" type="submit">Filter</button>
            </form>

            <div class="order-queue-list">
                @forelse ($orders as $order)
                    <a href="#order-{{ $order->id }}" class="order-queue-card">
                        <span class="order-card-state {{ $order->status }}">{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
                        <span class="order-card-top">
                            <strong>{{ $order->order_no }}</strong>
                            <small>{{ $order->placed_at?->format('M j, H:i') }}</small>
                        </span>
                        <span class="order-card-customer">{{ $order->guest_name ?: 'Guest order' }}</span>
                        <span class="order-card-bottom">
                            <small><i class="fas fa-chair"></i> Table {{ $order->diningTable?->name ?? '—' }}</small>
                            <strong>{{ number_format($order->grand_total ?? $order->subtotal, 2) }}</strong>
                        </span>
                    </a>
                @empty
                    <p class="order-queue-empty">No orders match your filters.</p>
                @endforelse
            </div>
        </section>

        <section class="order-details-panel order-details-list">
            @forelse ($orders as $order)
                @php
                    $nextStatus = $order->nextStatus();
                    $nextLabel = match ($nextStatus) {
                        'preparing' => 'Start preparing',
                        'ready' => 'Mark ready',
                        'completed' => 'Complete order',
                        default => null,
                    };
                @endphp
                <article class="order-details-entry" id="order-{{ $order->id }}">
                    <div class="order-details-heading">
                        <div>
                            <span class="admin-eyebrow">Order details</span>
                            <h2>{{ $order->order_no }}</h2>
                        </div>
                        <span class="order-status-pill {{ $order->status }}"><i></i>{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</span>
                    </div>
                    <div class="order-customer-details">
                        <div><span class="order-customer-avatar">{{ mb_strtoupper(mb_substr($order->guest_name ?: 'G', 0, 1)) }}</span><span><small>Customer</small><strong>{{ $order->guest_name ?: 'Guest' }}</strong></span></div>
                        <div><span class="order-detail-icon"><i class="fas fa-chair"></i></span><span><small>Table</small><strong>{{ $order->diningTable?->name ?? '—' }}</strong></span></div>
                        <div><span class="order-detail-icon"><i class="far fa-clock"></i></span><span><small>Received</small><strong>{{ $order->placed_at?->format('M j, H:i') }}</strong></span></div>
                        <div><span class="order-detail-icon"><i class="fas fa-phone"></i></span><span><small>Phone</small><strong>{{ $order->guest_phone ?: '—' }}</strong></span></div>
                    </div>
                    <div class="order-items-section">
                        <div class="order-section-heading"><h3>Items ordered</h3><span>{{ $order->items->sum('qty') }} items</span></div>
                        @foreach ($order->items as $item)
                            <div class="order-detail-item">
                                <span class="order-item-quantity">{{ $item->qty }}×</span>
                                <strong>{{ $item->item_name }}</strong>
                                <span>{{ number_format($item->line_total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="order-total-lines">
                        <div><span>Subtotal</span><strong>{{ number_format($order->subtotal, 2) }}</strong></div>
                        <div><span>Order status</span><strong>{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</strong></div>
                        <div class="order-grand-total"><span>Bill total</span><strong>{{ number_format($order->grand_total ?? $order->subtotal, 2) }}</strong></div>
                    </div>
                    @if ($nextStatus && $nextLabel)
                        <div class="order-detail-actions">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                <button class="admin-button" type="submit"><i class="fas fa-arrow-right"></i>{{ $nextLabel }}</button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <div class="order-details-empty">
                    <i class="fas fa-receipt"></i>
                    <h2>No orders to show</h2>
                    <p>New customer orders will appear here after checkout.</p>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
