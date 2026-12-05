@extends('admin.layouts.app')

@section('title', 'Add announcement')
@section('page-title', 'Add announcement')

@section('content')
    <div class="page-heading">
        <div><h1>Add announcement</h1><p>Enter the announcement details.</p></div>
    </div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.announcements.partials.form')
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Create announcement</button>
                <a class="button" href="{{ route('admin.announcements.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection