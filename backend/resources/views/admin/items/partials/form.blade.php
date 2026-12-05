<div class="form-grid">
    <div class="form-field">
        <label for="item-name">Name</label>
        <input class="form-control" id="item-name" name="name" value="{{ old('name', $item->name ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field">
        <label for="item-price">Price (MMK)</label>
        <input class="form-control" id="item-price" name="price" type="number" min="1" step="1" value="{{ old('price', $item->price ?? '') }}" required>
    </div>
    <div class="form-field">
        <label for="item-stock-quantity">Available stock</label>
        <input class="form-control" id="item-stock-quantity" name="stock_quantity" type="number" min="0" max="4294967295" step="1" value="{{ old('stock_quantity', $item->stock_quantity ?? 0) }}" required>
    </div>
    <div class="form-field full">
        <label for="item-category">Category</label>
        <input class="form-control" id="item-category" name="category" value="{{ old('category', $item->category ?? '') }}" maxlength="100" required>
    </div>
    <div class="form-field full">
        <label for="item-description">Description</label>
        <textarea class="form-control" id="item-description" name="description" maxlength="5000" required>{{ old('description', $item->description ?? '') }}</textarea>
    </div>
    <div class="form-field full">
        <label for="item-image">Image (optional)</label>
        <input class="form-control" id="item-image" name="image" type="file" accept="image/*">
        @if (isset($item))
            <img src="{{ $item->imageUrl() }}" alt="" style="width: 72px; height: 72px; object-fit: cover;">
        @endif
    </div>
</div>
