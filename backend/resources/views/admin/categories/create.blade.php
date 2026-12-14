@extends('admin.layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add category')

@section('content')
    <div class="page-heading"><div><h1>Add category</h1><p>Create a category for the store and its browse tiles.</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.categories.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Create category</button>
                <a class="button" href="{{ route('admin.categories.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
