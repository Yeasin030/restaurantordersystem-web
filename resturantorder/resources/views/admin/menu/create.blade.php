@extends('layouts.admin')

@section('title', 'Add menu item')
@section('breadcrumb', 'Add item')

@section('content')
<section id="add-menu-item" class="admin-panel menu-items-panel">
    <div class="admin-panel-heading">
        <div>
            <h2>Add menu item</h2>
            <p>Items are added to the selected branch menu.</p>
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
                <a href="{{ route('admin.menu.index') }}" class="menu-cancel-button">Cancel</a>
                <button class="admin-button" type="submit">
                    <i class="fas fa-plus"></i> Add item
                </button>
            </div>
        </form>
    @endif
</section>
@endsection