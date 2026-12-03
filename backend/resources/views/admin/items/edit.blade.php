@extends('admin.layouts.app')

@section('title', 'Edit '.$item->name)
@section('page-title', 'Edit item')

@section('content')
    <div class="page-heading"><div><h1>Edit item</h1><p>{{ $item->name }}</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.items.partials.form')
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Save changes</button>
                <a class="button" href="{{ route('admin.items.show', $item) }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
