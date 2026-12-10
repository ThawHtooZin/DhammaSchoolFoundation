@extends('admin.layouts.app')
@section('title', 'Edit magazine issue')
@section('page-title', 'Edit magazine issue')
@section('content')
    <div class="page-heading"><div><h1>Edit issue</h1><p>{{ $issue->title_en }}</p></div></div>
    <section class="card"><div class="card-body"><form method="POST" action="{{ route('admin.media.magazines.update', $issue) }}" enctype="multipart/form-data">@csrf @method('PATCH') @include('admin.media.magazines.form', ['issue' => $issue])<div class="actions mt-5"><button class="button button-primary" type="submit">Save changes</button><a class="button" href="{{ route('admin.media.magazines.show', $issue) }}">Cancel</a></div></form></div></section>
@endsection
