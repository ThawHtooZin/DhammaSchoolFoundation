@extends('admin.layouts.app')
@section('title', 'Add Dhamma School song')
@section('page-title', 'Add Dhamma School song')
@section('content')
    <div class="page-heading"><div><h1>Add Dhamma School song</h1><p>This collection does not use school class assignments.</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.dhamma-songs.store') }}" enctype="multipart/form-data">@csrf @include('admin.media.dhamma-songs.form')<div class="actions mt-5"><button class="button button-primary">Create song</button><a class="button" href="{{ route('admin.media.dhamma-songs.index') }}">Cancel</a></div></form></div></section>
@endsection
