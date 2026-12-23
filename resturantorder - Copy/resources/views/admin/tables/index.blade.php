@extends('layouts.admin')

@section('title', 'Manage Tables')
@section('breadcrumb', 'Manage tables')

@section('content')
@php
    $labels = ['available' => 'Available', 'occupied' => 'Occupied', 'bill_requested' => 'Bill requested', 'reserved' => 'Reserved'];
    $styles = ['available' => 'available', 'occupied' => 'dining', 'bill_requested' => 'reserved', 'reserved' => 'reserved'];
@endphp
<div class="admin-page table-management-page">
    <header class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">Floor plan</span>
            <h1>Manage Tables</h1>
            <p>Review dining table availability and manage table capacity.</p>
        </div>
        <span class="admin-count">{{ $tables->where('is_active', true)->count() }} active tables</span>
    </header>

    <div class="table-workspace-grid">
        <aside class="table-activity-panel">
            <div class="table-activity-heading">
                <div><h2>Table activity</h2><p>{{ $tables->count() }} tables across accessible branches</p></div>
                <span class="table-online-indicator" title="Live table records"></span>
            </div>
            <div class="table-filter-tabs" aria-label="Table totals">
                <span>Available <strong>{{ $counts->get('available', 0) }}</strong></span>
                <span>Occupied <strong>{{ $counts->get('occupied', 0) }}</strong></span>
                <span>Reserved <strong>{{ $counts->get('reserved', 0) }}</strong></span>
            </div>
            <div class="table-activity-list">
                @forelse ($tables as $table)
                    @php($style = $styles[$table->status] ?? 'reserved')
                    <div class="table-activity-item">
                        <span class="table-activity-status {{ $style }}">
                            <i class="fas {{ $table->status === 'available' ? 'fa-check' : ($table->status === 'occupied' ? 'fa-utensils' : 'fa-clock') }}"></i>
                        </span>
                        <span class="table-activity-info">
                            <strong>{{ $table->name }} · {{ $table->branch?->name }}</strong>
                            <small><i class="fas fa-user-group"></i> {{ $table->capacity }} seats</small>
                        </span>
                        <span class="table-activity-label {{ $style }}">{{ $labels[$table->status] ?? ucfirst($table->status) }}</span>
                    </div>
                @empty
                    <p class="table-list-empty">No tables are configured yet.</p>
                @endforelse
            </div>
            <div class="table-preview-note"><i class="fas fa-info-circle"></i> Occupancy follows open table sessions; those states are not manually overwritten.</div>
        </aside>

        <section class="table-map-panel">
            <div class="table-map-heading">
                <div><h2>Dining tables</h2><p>Create a table or update its name, capacity, and reservation state.</p></div>
            </div>
            <div class="admin-panel table-create-panel">
                <form method="POST" action="{{ route('admin.tables.store') }}" class="table-create-form">
                    @csrf
                    <label class="admin-field">Table name
                        <input class="admin-input" name="name" value="{{ old('name') }}" maxlength="50" required>
                    </label>
                    <label class="admin-field">Seats
                        <input class="admin-input" type="number" name="capacity" min="1" max="100" value="{{ old('capacity', 4) }}" required>
                    </label>
                    @if (auth()->user()->branch_id === null)
                        <label class="admin-field">Branch
                            <select class="admin-input" name="branch_id" required>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected(old('branch_id', $defaultBranchId) == $branch->id)>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    <button class="admin-button" type="submit"><i class="fas fa-plus"></i> Add table</button>
                </form>
            </div>

            <div class="admin-table-wrap table-admin-list">
                <table class="admin-table">
                    <thead><tr><th>Table</th><th>Branch</th><th>Seats</th><th>Status</th><th>Manage</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($tables as $table)
                        <tr>
                            <td><strong>{{ $table->name }}</strong><small>QR {{ substr($table->qr_token, 0, 8) }}…</small></td>
                            <td>{{ $table->branch?->name }}</td>
                            <td>
                                <input form="table-update-{{ $table->id }}" class="admin-input table-capacity-input" type="number" name="capacity" min="1" max="100" value="{{ $table->capacity }}" required>
                            </td>
                            <td><span class="table-activity-label {{ $styles[$table->status] ?? 'reserved' }}">{{ $labels[$table->status] ?? ucfirst($table->status) }}</span></td>
                            <td>
                                @if (in_array($table->status, ['available', 'reserved'], true))
                                    <select form="table-update-{{ $table->id }}" class="admin-input table-status-input" name="status">
                                        <option value="available" @selected($table->status === 'available')>Available</option>
                                        <option value="reserved" @selected($table->status === 'reserved')>Reserved</option>
                                    </select>
                                @else
                                    <small>Session controlled</small>
                                @endif
                                <input form="table-update-{{ $table->id }}" class="admin-input table-name-input" name="name" value="{{ $table->name }}" maxlength="50" required>
                            </td>
                            <td>
                                <form id="table-update-{{ $table->id }}" method="POST" action="{{ route('admin.tables.update', $table->id) }}">
                                    @csrf @method('PATCH')
                                    @if (in_array($table->status, ['available', 'reserved'], true))
                                        <button class="admin-button admin-button-small" type="submit">Save</button>
                                    @endif
                                </form>
                                @if ($table->status !== 'occupied' && $table->status !== 'bill_requested')
                                    <form method="POST" action="{{ route('admin.tables.destroy', $table->id) }}" onsubmit="return confirm('Deactivate this table?')">
                                        @csrf @method('DELETE')
                                        <button class="admin-inline-danger" type="submit">Deactivate</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-empty">No tables match your branch access.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
