@extends('admin.layouts.app')
@section('title', 'Edit gallery album')
@section('page-title', 'Edit gallery album')
@section('content')
    <div class="page-heading"><div><h1>Edit album</h1><p>{{ $album->title_en }}</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.gallery.update', $album) }}" enctype="multipart/form-data">@csrf @method('PATCH') @include('admin.media.gallery.form', ['album' => $album])<div class="actions mt-5"><button class="button button-primary" type="submit">Save changes</button><a class="button" href="{{ route('admin.media.gallery.show', $album) }}">Cancel</a></div></form></div></section>
@endsection
