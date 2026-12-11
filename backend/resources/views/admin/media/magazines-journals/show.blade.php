@extends('admin.layouts.app')
@section('title', $issue->title_en)
@section('page-title', 'Magazines & Journals')
@section('content')
    <div class="page-heading"><div><h1>{{ $issue->title_en }}</h1><p>{{ $issue->is_journal ? 'Journal' : 'Magazine' }} · {{ $issue->publication_date->format('Y-m-d') }} · {{ $issue->is_published ? 'Published' : 'Draft' }}</p></div>@can('media-magazines.update')<a class="button button-primary" href="{{ route('admin.media.magazines.edit', $issue) }}">Edit publication</a>@endcan</div>
    <section class="card"><div class="card-body"><p>{{ $issue->summary_en }}</p><p class="mt-4">PDF: {{ $issue->pdf_path ? number_format($issue->pdf_size / 1024 / 1024, 1).' MB' : 'Not uploaded' }}</p>@if ($issue->is_published && $issue->pdf_path)<a class="button mt-4" href="{{ route('api.media-files.show', ['mediaType' => $issue->is_journal ? 'journal' : 'magazine', 'mediaId' => $issue->id]) }}" target="_blank" rel="noreferrer">Preview PDF</a>@endif</div></section>
@endsection
