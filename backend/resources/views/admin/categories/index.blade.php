@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
    <div class="page-heading">
        <div><h1>Categories</h1><p>Manage bilingual store categories, their images, visibility, and order.</p></div>
        @can('categories.create')
            <a class="button button-primary" href="{{ route('admin.categories.create') }}">Add category</a>
        @endcan
    </div>
    <section class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Category</th><th>Burmese name</th><th>Items</th><th>Order</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td><div style="display:flex;align-items:center;gap:10px">
                                @if ($category->image_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($category->image_path) }}" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:6px">@endif
                                <strong>{{ $category->name }}</strong>
                            </div></td>
                            <td>{{ $category->name_mm ?: '—' }}</td>
                            <td>{{ number_format($category->items_count) }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td><span class="badge">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="actions">
                                @can('categories.update')<a class="button" href="{{ route('admin.categories.edit', $category) }}">Edit</a>@endcan
                                @can('categories.delete')
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Its items will move to Uncategorized.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No categories created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $categories->links() }}</div>
    </section>
@endsection
