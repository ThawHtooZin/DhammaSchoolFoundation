@extends('admin.layouts.app')
@section('title', 'Add magazine issue')
@section('page-title', 'Add magazine issue')
@section('content')
    <div class="page-heading"><div><h1>Add magazine issue</h1><p>Provide issue details in English and Burmese.</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.magazines.store') }}" enctype="multipart/form-data">@csrf @include('admin.media.magazines.form')<div class="actions mt-5"><button class="button button-primary" type="submit">Create issue</button><a class="button" href="{{ route('admin.media.magazines.index') }}">Cancel</a></div></form></div></section>
@endsection
