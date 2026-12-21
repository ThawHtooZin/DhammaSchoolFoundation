@extends('admin.layouts.app')
@section('title', 'Edit publication')
@section('page-title', 'Edit publication')
@section('content')
    <div class="page-heading"><div><h1>Edit publication</h1><p>{{ $issue->title_en }} · {{ $issue->is_journal ? 'Journal' : 'Magazine' }}</p></div></div>
    <section class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.media.magazines.update', $issue) }}" enctype="multipart/form-data" data-publication-upload>
                @csrf
                @method('PATCH')
                @include('admin.media.magazines-journals.form', ['issue' => $issue])
                <div class="actions mt-5">
                    <button class="button button-primary" type="submit">Save changes</button>
                    <a class="button" href="{{ route('admin.media.magazines.show', $issue) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection
