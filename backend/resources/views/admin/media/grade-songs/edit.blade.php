@extends('admin.layouts.app')
@section('title', 'Edit class song')
@section('page-title', 'Edit class song')
@section('content')
    <div class="page-heading"><div><h1>Edit class song</h1><p>{{ $songTrack->title_en }}</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.grade-songs.update', $songTrack) }}" enctype="multipart/form-data">@csrf @method('PATCH') @include('admin.media.grade-songs.form', ['songTrack' => $songTrack])<div class="actions mt-5"><button class="button button-primary">Save changes</button><a class="button" href="{{ route('admin.media.grade-songs.index') }}">Cancel</a></div></form></div></section>
@endsection
