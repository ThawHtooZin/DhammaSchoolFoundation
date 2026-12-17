@extends('admin.layouts.app')

@section('title', 'Items')
@section('page-title', 'Items')

@section('content')
    <div class="page-heading">
        <div><h1>Items</h1><p>Manage sale items available to customers.</p></div>
        @can('items.create')
            <a class="button button-primary" href="{{ route('admin.items.create') }}">Add item</a>
        @endcan
    </div>
    @can('items.update')
        <section class="card">
            <h2>Product image optimization</h2>
            <p>Generate cached WebP thumbnails, display images and zoom images for all existing product photos and option images. Original files are kept.</p>
            @php
                $imageBatchActive = $imageBatch && ! $imageBatch->cancelled_at && $imageBatch->pending_jobs > $imageBatch->failed_jobs;
                $imageJobsDone = $imageBatch ? min($imageBatch->total_jobs, $imageBatch->total_jobs - $imageBatch->pending_jobs + $imageBatch->failed_jobs) : 0;
            @endphp
            <div class="actions">
                <form method="POST" action="{{ route('admin.items.optimize-images') }}">
                    @csrf
                    <button class="button button-primary" type="submit" @disabled($imageBatchActive)>Optimize all product images</button>
                </form>
                <a class="button" href="{{ route('admin.items.index') }}">Refresh progress</a>
            </div>
            @if ($imageBatch)
                <p role="status">{{ $imageBatchActive ? 'Optimization running' : 'Optimization finished' }}. Queue jobs completed {{ $imageJobsDone }} of {{ $imageBatch->total_jobs }}. Failed jobs {{ $imageBatch->failed_jobs }}.</p>
            @endif
            @if ($failedImageCount > 0)
                <p>{{ $failedImageCount }} image(s) have failed. Run optimization again to retry.</p>
                <ul>
                    @foreach ($failedImages as $image)
                        <li>{{ $image->source_path }} · {{ $image->error }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endcan
    <section class="card">
        <form class="filter-row" method="GET" action="{{ route('admin.items.index') }}">
            <div class="form-field">
                <label for="item-search">Search by item name</label>
                <input class="form-control" id="item-search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="255">
            </div>
            <div class="form-field">
                <label for="item-category-filter">Category</label>
                <select class="form-control" id="item-category-filter" name="category_id">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="button" type="submit">Search</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Item</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <img src="{{ $item->imageUrl() }}" alt="" class="size-12 rounded-sm object-cover">
                                <a href="{{ route('admin.items.show', $item) }}">{{ $item->name }}</a>
                            </td>
                            <td>{{ $item->category }}</td>
                            <td>{{ number_format($item->price) }} MMK</td>
                            <td>{{ number_format($item->availableStock()) }} <span class="text-muted">({{ $item->variants->count() }} variants)</span></td>
                            <td><span class="badge">{{ $item->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="actions">
                                <a class="button" href="{{ route('admin.items.show', $item) }}">View</a>
                                @can('items.update')
                                    <a class="button" href="{{ route('admin.items.edit', $item) }}">Edit</a>
                                @endcan
                                @can('items.activate')
                                    <form method="POST" action="{{ route('admin.items.activation', $item) }}">
                                        @csrf
                                        <input type="hidden" name="is_active" value="{{ $item->is_active ? '0' : '1' }}">
                                        <button class="button" type="submit">{{ $item->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                @endcan
                                @can('items.delete')
                                    <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this item? It will be removed from the shop and customer carts. Existing orders will be kept.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No items found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $items->links() }}</div>
    </section>
@endsection
