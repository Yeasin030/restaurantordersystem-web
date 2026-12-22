<section id="add-menu-item" class="admin-panel menu-items-panel">
    <div class="admin-panel-heading">
        <div>
            <h2>Add menu item</h2>
            <p>Items are added to the current branch menu.</p>
        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="admin-notice">
            <i class="fas fa-info-circle"></i>
            <p>Create a menu category before adding dishes.</p>
        </div>
    @else
        <form method="POST" action="{{ route('admin.menu.store') }}" class="menu-modal-fields">
            @csrf
            <label class="admin-field">Item name
                <input class="admin-input" name="name" value="{{ old('name') }}" maxlength="150" required>
            </label>
            <label class="admin-field">Category
                <select class="admin-input" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name_en }}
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
                <textarea class="admin-input" name="description" rows="2" maxlength="5000">{{ old('description') }}</textarea>
            </label>
            <label class="menu-modal-availability">
                <input type="checkbox" name="is_available" value="1" checked>
                Available to order
            </label>
            <div class="admin-form-actions">
                <button class="admin-button" type="submit">
                    <i class="fas fa-plus"></i> Add item
                </button>
            </div>
        </form>
    @endif
</section>