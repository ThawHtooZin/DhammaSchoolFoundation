@extends('admin.layouts.app')

@section('title', 'Edit '.$activity->title)
@section('page-title', 'Edit activity')

@section('content')
    <div class="page-heading">
        <div><h1>Edit activity</h1><p>{{ $activity->title }}</p></div>
    </div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.activities.update', $activity) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.activities.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save changes</button>
                <a class="button" href="{{ route('admin.activities.show', $activity) }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
