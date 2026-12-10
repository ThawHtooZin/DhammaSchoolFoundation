@extends('admin.layouts.app')
@section('title', 'Add class song')
@section('page-title', 'Add class song')
@section('content')
    <div class="page-heading"><div><h1>Add class song</h1><p>Assign the track to one individual class.</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.grade-songs.store') }}" enctype="multipart/form-data">@csrf @include('admin.media.grade-songs.form')<div class="actions mt-5"><button class="button button-primary">Create song</button><a class="button" href="{{ route('admin.media.grade-songs.index') }}">Cancel</a></div></form></div></section>
@endsection
