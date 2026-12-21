@extends('admin.layouts.app')
@section('title', 'Add publication')
@section('page-title', 'Add publication')
@section('content')
    <div class="page-heading"><div><h1>Add magazine or journal</h1><p>Provide publication details.</p></div></div>
    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.media.magazines.store') }}" enctype="multipart/form-data" data-publication-upload>
                @csrf
                @include('admin.media.magazines-journals.form')
                <div class="actions mt-5">
                    <button class="button button-primary" type="submit">Create publication</button>
                    <a class="button" href="{{ route('admin.media.magazines.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
