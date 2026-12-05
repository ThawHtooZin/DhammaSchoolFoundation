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
        </div>
    </div>
    <section class="card"><div class="card-body">
        <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}" style="max-width: 240px; max-height: 240px; object-fit: contain;">
        <p><strong>Category:</strong> {{ $item->category }}</p>
        <p>{{ $item->description }}</p>
        <p><strong>{{ number_format($item->price) }} MMK</strong></p>
        <p><strong>Available stock:</strong> {{ number_format($item->availableStock()) }}</p>
        @can('items.activate')
            <form method="POST" action="{{ route('admin.items.activation', $item) }}">
                @csrf
                <input type="hidden" name="is_active" value="{{ $item->is_active ? '0' : '1' }}">
                <button class="button" type="submit">{{ $item->is_active ? 'Deactivate item' : 'Activate item' }}</button>
            </form>
        @endcan
    </div></section>
@endsection
