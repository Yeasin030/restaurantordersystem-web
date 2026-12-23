@extends('layouts.admin')

@section('title', 'Manage Menu')
@section('breadcrumb', 'Manage menu')

@section('content')
<div class="admin-page menu-management-page">
    <header class="admin-page-heading">
        <div>
            <span class="admin-eyebrow">Restaurant catalog</span>
            <h1>Manage Menu</h1>
            <p>Maintain menu item details, prices, and availability for {{ $branchName ?? 'your branch' }}.</p>
        </div>
        <span class="admin-count">{{ $items->unique('id')->count() }} menu items</span>
        <a href="{{ route('admin.menu.create') }}" class="admin-button">
            <i class="fas fa-plus"></i> Add item
        </a>
    </header>

    <section id="add-menu-item" class="admin-panel menu-items-panel">
        <div class="admin-panel-heading">
            <div>
                <h2>Add menu item</h2>
                <p>Add a dish to the selected branch menu.</p>
            </div>
        </div>

        @if ($branches->isEmpty())
            <div class="admin-notice">
                <i class="fas fa-info-circle"></i>
                <p>Create an active branch before adding dishes.</p>
            </div>
        @else
            <form method="POST" action="{{ route('admin.menu.store') }}" class="menu-modal-fields">
                @csrf
                @if ($errors->any())
                    <div class="admin-notice menu-description-field">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <label class="admin-field">Item name
                    <input class="admin-input" name="name" value="{{ old('name') }}" maxlength="150" required>
                </label>
                <label class="admin-field">Category
                    <select class="admin-input" name="category_id">
                        @if ($categories->isNotEmpty())
                            <option value="">Select category</option>
                        @endif
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name_en }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="admin-field">Or new category
                    <input class="admin-input" name="new_category_name" value="{{ old('new_category_name') }}" maxlength="120" placeholder="Burgers, Pizza, Drinks...">
                </label>
                <label class="admin-field">Branch
                    <select class="admin-input" name="branch_id" required>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected((string) old('branch_id', $defaultBranchId) === (string) $branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="admin-field">Price ({{ $currency }})
                    <input class="admin-input" name="price" type="number" min="0.01" step="0.01" value="{{ old('price') }}" required>
                </label>
                <label class="admin-field">Image path
                    <input class="admin-input" name="image_path" value="{{ old('image_path') }}" maxlength="255" placeholder="/frontend/img/menu/item.jpg">
                </label>
                <label class="admin-field menu-description-field">Description
                    <textarea class="admin-input" name="description" rows="3" maxlength="5000">{{ old('description') }}</textarea>
                </label>
                <label class="menu-modal-availability">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', '1') === '1')>
                    Available to order
                </label>
                <div class="admin-form-actions menu-description-field">
                    <button class="admin-button" type="submit">
                        <i class="fas fa-plus"></i> Add item
                    </button>
                </div>
            </form>
        @endif
    </section>

    <section class="admin-panel menu-items-panel">
        <div class="menu-items-toolbar">
            <div><h2>Menu items</h2><p>Availability and price for your branch.</p></div>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table menu-admin-table">
                <thead><tr><th>Item</th><th>Category</th><th>Price ({{ $currency }})</th><th>Available</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse ($items->unique('id') as $item)
                    @php($formId = 'menu-update-'.$item->id)
                    <tr>
                        <td>
                            <div class="menu-admin-item">
                                <img src="{{ $item->image_path ?: asset('frontend/img/off-img.jpg') }}" alt="">
                                <span>
                                    <input form="{{ $formId }}" class="admin-input menu-edit-name" name="name" value="{{ $item->name_en }}" maxlength="150" required>
                                    <small>{{ $item->description_en }}</small>
                                </span>
                            </div>
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.menu.update', $item->id) }}">
                                @csrf @method('PATCH')
                                <input form="{{ $formId }}" type="hidden" name="category_id" value="{{ $item->category_id }}">
                                <input form="{{ $formId }}" type="hidden" name="description" value="{{ $item->description_en }}">
                                <input form="{{ $formId }}" type="hidden" name="image_path" value="{{ $item->image_path }}">
                            </form>
                        </td>
                        <td>{{ $item->category_name }}</td>
                        <td>
                            <input form="{{ $formId }}" class="admin-input menu-edit-price" name="price" type="number" min="0.01" step="0.01" value="{{ $item->price_override ?? $item->base_price }}" required>
                        </td>
                        <td>
                            <select form="{{ $formId }}" class="admin-input menu-availability-select" name="is_available">
                                <option value="1" @selected($item->is_available)>Available</option>
                                <option value="0" @selected(! $item->is_available)>Unavailable</option>
                            </select>
                        </td>
                        <td>
                            <div class="menu-item-actions">
                                <button form="{{ $formId }}" type="submit" aria-label="Save {{ $item->name_en }}"><i class="fas fa-check"></i></button>
                                <form method="POST" action="{{ route('admin.menu.destroy', $item->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" aria-label="Hide {{ $item->name_en }}"><i class="fas fa-eye-slash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">No menu items have been added to this branch.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="menu-preview-note"><i class="fas fa-info-circle"></i> Changes are saved to the restaurant catalog and branch availability.</div>
</div>
@endsection
