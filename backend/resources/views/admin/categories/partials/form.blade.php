<div class="form-grid">
    <div class="form-field">
        <label for="category-name">Name (English)</label>
        <input class="form-control" id="category-name" name="name" value="{{ old('name', $category->name) }}" maxlength="100" required>
    </div>
    <div class="form-field">
        <label for="category-name-mm">Name (Burmese)</label>
        <input class="form-control" id="category-name-mm" name="name_mm" value="{{ old('name_mm', $category->name_mm) }}" maxlength="100" lang="my">
    </div>
    <div class="form-field">
        <label for="category-image">Category image</label>
        <input class="form-control" id="category-image" name="image" type="file" accept="image/*">
        <span class="text-muted">Optional. Used on the shop’s category tiles. Maximum 5 MB.</span>
        @if ($category->image_path)
            <div class="flex items-center gap-3 mt-2">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->image_path) }}" alt="" class="size-16 rounded object-cover">
                <label><input name="remove_image" type="checkbox" value="1"> Remove current image</label>
            </div>
        @endif
    </div>
    <div class="form-field">
        <label for="category-sort-order">Display order</label>
        <input class="form-control" id="category-sort-order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required>
    </div>
    <div class="form-field full">
        <label><input name="is_active" type="hidden" value="0"><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true))> Show this category in the shop</label>
    </div>
</div>
