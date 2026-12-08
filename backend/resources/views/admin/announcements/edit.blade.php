@extends('admin.layouts.app')

@section('title', 'Edit '.$announcement->title)
@section('page-title', 'Edit announcement')

@section('content')
    <div class="page-heading">
        <div><h1>Edit announcement</h1><p>{{ $announcement->title }}</p></div>
    </div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.announcements.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save changes</button>
                <a class="button" href="{{ route('admin.announcements.show', $announcement) }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection