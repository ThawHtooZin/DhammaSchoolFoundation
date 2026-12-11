@extends('admin.layouts.app')
@section('title', 'Add gallery album')
@section('page-title', 'Add gallery album')
@section('content')
    <div class="page-heading"><div><h1>Add gallery album</h1><p>Use both languages so the album is ready for the public site.</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.gallery.store') }}" enctype="multipart/form-data">@csrf @include('admin.media.gallery.form')<div class="actions mt-5"><button class="button button-primary" type="submit">Create album</button><a class="button" href="{{ route('admin.media.gallery.index') }}">Cancel</a></div></form></div></section>
@endsection
