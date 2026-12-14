<div class="form-grid">
    <div class="form-field">
        <label for="item-name">Name</label>
        <input class="form-control" id="item-name" name="name" value="{{ old('name', $item->name ?? '') }}" maxlength="255" required>
    </div>
    <div class="form-field">
        <div class="flex items-center justify-between gap-3">
            <label for="item-category">Category</label>
            @can('categories.create')<a href="{{ route('admin.categories.create') }}">Add category</a>@endcan
        </div>
        <select class="form-control" id="item-category" name="category_id" @required(! isset($item))>
            <option value="">{{ isset($item) ? 'Uncategorized' : 'Choose a category' }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}{{ $category->is_active ? '' : ' (Inactive)' }}
                </option>
            @endforeach
        </select>
        @if ($categories->isEmpty() && ! isset($item))
            <span class="text-muted">Create a category before adding an item.</span>
        @endif
    </div>
</div>
@include('admin.items.partials.variant-builder')
