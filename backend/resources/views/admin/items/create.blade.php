@extends('admin.layouts.app')

@section('title', 'Add item')
@section('page-title', 'Add item')

@section('content')
    <div class="page-heading"><div><h1>Add item</h1><p>Enter the sale item details.</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.items.partials.form')
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Create item</button>
                <a class="button" href="{{ route('admin.items.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
