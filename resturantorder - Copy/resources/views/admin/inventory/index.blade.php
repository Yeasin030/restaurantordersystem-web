@extends('layouts.admin')

@section('title', 'Inventory')
@section('breadcrumb', 'Inventory')

@section('content')
<div class="admin-page inventory-page">
    <header class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">Stock control</span>
            <h1>Inventory</h1>
            <p>Track ingredient quantities and branch reorder thresholds.</p>
        </div>
        <span class="admin-count">{{ $summary['items'] }} stock records</span>
    </header>

    <section class="inventory-summary" aria-label="Inventory summary">
        <article>
            <span class="inventory-summary-icon total"><i class="fas fa-boxes"></i></span>
            <span><small>Inventory records</small><strong>{{ $summary['items'] }}</strong></span>
        </article>
        <article>
            <span class="inventory-summary-icon low"><i class="fas fa-exclamation-circle"></i></span>
            <span><small>Low stock</small><strong>{{ $summary['low'] }}</strong></span>
        </article>
        <article>
            <span class="inventory-summary-icon out"><i class="fas fa-xmark"></i></span>
            <span><small>Out of stock</small><strong>{{ $summary['out'] }}</strong></span>
        </article>
        <article>
            <span class="inventory-summary-icon value"><i class="fas fa-scale-balanced"></i></span>
            <span><small>Valuation</small><strong>Not tracked</strong></span>
        </article>
    </section>

    <section class="admin-panel inventory-panel">
        <div class="inventory-toolbar">
            <div><h2>Add ingredient stock</h2><p>Opening quantity is recorded as a purchase movement.</p></div>
        </div>
        <form method="POST" action="{{ route('admin.inventory.store') }}" class="inventory-modal-fields">
            @csrf
            <label class="admin-field">Ingredient
                <input class="admin-input" name="name" value="{{ old('name') }}" maxlength="120" required>
            </label>
            <label class="admin-field">Unit
                <select class="admin-input" name="unit" required>
                    @foreach ($units as $unit)
                        <option value="{{ $unit }}" @selected(old('unit', 'kg') === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
            </label>
            <label class="admin-field">Opening quantity
                <input class="admin-input" type="number" name="quantity" min="0" step="0.001" value="{{ old('quantity', '0') }}" required>
            </label>
            <label class="admin-field">Low stock threshold
                <input class="admin-input" type="number" name="low_stock_threshold" min="0" step="0.001" value="{{ old('low_stock_threshold', '0') }}" required>
            </label>
            <label class="admin-field">Branch
                <select class="admin-input" name="branch_id" required>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}" @selected(old('branch_id', $defaultBranchId) == $branch->id)>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </label>
            <div class="admin-form-actions"><button class="admin-button" type="submit"><i class="fas fa-plus"></i> Add stock</button></div>
        </form>
    </section>

    <section class="admin-panel inventory-panel">
        <div class="inventory-toolbar">
            <div><h2>Stock items</h2><p>Adjust quantities or reorder levels. Every quantity change is logged.</p></div>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table inventory-table">
                <thead><tr><th>Ingredient</th><th>Branch</th><th>Current stock</th><th>Reorder point</th><th>Status</th><th>Adjust stock</th></tr></thead>
                <tbody>
                @forelse ($items as $item)
                    @php
                        $quantity = (float) ($item->quantity ?? 0);
                        $threshold = (float) ($item->low_stock_threshold ?? 0);
                        $status = $quantity <= 0 ? 'out' : ($quantity <= $threshold ? 'low' : 'in');
                        $statusLabel = ['in' => 'In stock', 'low' => 'Low stock', 'out' => 'Out of stock'][$status];
                    @endphp
                    <tr>
                        <td><span class="inventory-item-name"><strong>{{ $item->name }}</strong><small>{{ strtoupper($item->unit) }}</small></span></td>
                        <td>{{ $item->branch_name ?? 'No stock at branch' }}</td>
                        <td>
                            <div class="inventory-stock-cell">
                                <span><strong>{{ number_format($quantity, 3) }}</strong> {{ $item->unit }}</span>
                                <span class="inventory-stock-bar"><i class="{{ $status }}" style="width: {{ $threshold > 0 ? min(100, max(5, round($quantity / ($threshold * 2) * 100))) : ($quantity > 0 ? 100 : 0) }}%"></i></span>
                            </div>
                        </td>
                        <td>
                            @if ($item->branch_id)
                                <form method="POST" action="{{ route('admin.inventory.threshold', $item->id) }}" class="inventory-inline-form">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="branch_id" value="{{ $item->branch_id }}">
                                    <input class="admin-input inventory-threshold-input" type="number" name="low_stock_threshold" min="0" step="0.001" value="{{ number_format($threshold, 3, '.', '') }}" required>
                                    <button class="admin-button admin-button-small" type="submit">Save</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                        <td><span class="inventory-status {{ $status }}">{{ $statusLabel }}</span></td>
                        <td>
                            @if ($item->branch_id)
                                <form method="POST" action="{{ route('admin.inventory.adjust', $item->id) }}" class="inventory-adjust-form">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="branch_id" value="{{ $item->branch_id }}">
                                    <input class="admin-input inventory-quantity-input" type="number" name="quantity" min="0.001" step="0.001" placeholder="Qty" required>
                                    <select class="admin-input inventory-direction-input" name="direction" aria-label="Stock adjustment direction">
                                        <option value="in">Add</option>
                                        <option value="out">Remove</option>
                                    </select>
                                    <button class="admin-button admin-button-small" type="submit">Adjust</button>
                                </form>
                            @else
                                <small>Create a branch stock record to adjust.</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-empty">No ingredients have been added to inventory.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="inventory-preview-note"><i class="fas fa-info-circle"></i> Inventory valuation and supplier details are not part of the imported schema.</div>
</div>
@endsection
