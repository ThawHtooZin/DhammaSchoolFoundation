@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit category')

@section('content')
    <div class="page-heading"><div><h1>Edit category</h1><p>Update how this category appears across the store.</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.categories.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save category</button>
                <a class="button" href="{{ route('admin.categories.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
