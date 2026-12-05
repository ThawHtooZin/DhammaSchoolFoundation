@extends('admin.layouts.app')

@section('title', $announcement->title)
@section('page-title', 'Announcement details')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $announcement->title }}</h1>
            <p><span class="badge">{{ $announcement->status ? 'Active' : 'Inactive' }}</span></p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('admin.announcements.index') }}">Back to announcements</a>
            @can('announcements.update')
                <a class="button button-primary" href="{{ route('admin.announcements.edit', $announcement) }}">Edit announcement</a>
            @endcan
            @can('announcements.delete')
                <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                    onsubmit="return confirm('Delete this announcement?')">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete announcement</button>
                </form>
            @endcan
        </div>
    </div>
    <section class="card"><div class="card-body">
        @if ($announcement->imageUrl())
            <img src="{{ $announcement->imageUrl() }}" alt="{{ $announcement->title }}"
                style="max-width: 320px; max-height: 320px; object-fit: contain;">
        @endif
        <p><strong>Publish at:</strong> {{ $announcement->publish_at?->format('Y-m-d H:i') ?? 'Immediately' }}</p>
        <p><strong>Created by:</strong> {{ $announcement->createdBy?->name ?? 'Unknown' }}</p>
        <p><strong>Created:</strong> {{ $announcement->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Last updated:</strong> {{ $announcement->updated_at->format('Y-m-d H:i') }}</p>
        <hr>
        <div style="white-space: pre-line;">{{ $announcement->content }}</div>
    </div></section>
@endsection
