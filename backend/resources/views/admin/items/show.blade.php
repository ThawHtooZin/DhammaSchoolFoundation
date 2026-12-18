@extends('admin.layouts.app')

@section('title', $item->name)
@section('page-title', 'Item details')

@section('content')
    <div class="page-heading">
        <div><h1>{{ $item->name }}</h1><p><span class="badge">{{ $item->is_active ? 'Active' : 'Inactive' }}</span></p></div>
        <div class="actions">
            <a class="button" href="{{ route('admin.items.index') }}">Back to items</a>
            @can('items.update')
                <a class="button button-primary" href="{{ route('admin.items.edit', $item) }}">Edit item</a>
            @endcan
            @can('items.delete')
                <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this item? It will be removed from the shop and customer carts. Existing orders will be kept.');">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete item</button>
                </form>
            @endcan
        </div>
    </div>
    @canany(['items.update', 'items.create'])
        @include('admin.items.partials.image-optimization', ['bulk' => false])
    @endcanany
    <section class="card"><div class="card-body">
        <p><strong>Category:</strong> {{ $item->category }}</p>
        <h2>Variants</h2>
        <div class="table-wrap"><table><thead><tr><th>Options</th><th>Price</th><th>Stock</th><th>Status</th><th>Gallery</th></tr></thead><tbody>
            @foreach ($item->variants as $variant)
                <tr>
                    <td>{{ collect($variant->option_values)->map(fn ($value, $key) => $key.': '.$value)->join(' · ') ?: 'Default' }} @if ($variant->is_default)<span class="badge">Default</span>@endif</td>
                    <td>{{ number_format($variant->price) }} MMK</td>
                    <td>{{ number_format($variant->stock_quantity) }}</td>
                    <td>{{ $variant->is_active ? 'Active' : 'Inactive' }}</td>
                    <td class="actions">@foreach ($variant->images as $image)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text }}" class="size-12 rounded-sm object-cover">@endforeach</td>
                </tr>
            @endforeach
        </tbody></table></div>
        @can('items.activate')
            <form method="POST" action="{{ route('admin.items.activation', $item) }}">
                @csrf
                <input type="hidden" name="is_active" value="{{ $item->is_active ? '0' : '1' }}">
                <button class="button" type="submit">{{ $item->is_active ? 'Deactivate item' : 'Activate item' }}</button>
            </form>
        @endcan
    </div></section>
@endsection
