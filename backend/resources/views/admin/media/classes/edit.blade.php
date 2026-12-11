@extends('admin.layouts.app')
@section('title', 'Edit song class')
@section('page-title', 'Edit song class')
@section('content')
    <div class="page-heading"><div><h1>Edit song class</h1><p>{{ $schoolClass->name_en }}</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.classes.update', $schoolClass) }}">@csrf @method('PATCH') @include('admin.media.classes.form', ['schoolClass' => $schoolClass])<div class="actions mt-5"><button class="button button-primary">Save changes</button><a class="button" href="{{ route('admin.media.classes.index') }}">Cancel</a></div></form></div></section>
@endsection
