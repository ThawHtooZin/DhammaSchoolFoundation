@extends('admin.layouts.app')

@section('title', 'Add activity')
@section('page-title', 'Add activity')

@section('content')
    <div class="page-heading">
        <div><h1>Add activity</h1><p>Enter the activity details and optional media.</p></div>
    </div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.activities.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.activities.partials.form')
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Create activity</button>
                <a class="button" href="{{ route('admin.activities.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
