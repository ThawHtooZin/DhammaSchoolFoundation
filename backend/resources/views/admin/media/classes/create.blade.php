@extends('admin.layouts.app')
@section('title', 'Add song class')
@section('page-title', 'Add song class')
@section('content')
    <div class="page-heading"><div><h1>Add song class</h1><p>Enter the class name in English and Burmese.</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.classes.store') }}">@csrf @include('admin.media.classes.form')<div class="actions mt-5"><button class="button button-primary">Create class</button><a class="button" href="{{ route('admin.media.classes.index') }}">Cancel</a></div></form></div></section>
@endsection
