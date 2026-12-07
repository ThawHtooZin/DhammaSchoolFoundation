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
        <p><strong>Publish at:</strong> {{ $announcement->publish_at?->format('Y-m-d H:i') ?? 'Immediately' }}</p>
        <p><strong>Created by:</strong> {{ $announcement->createdBy?->name ?? 'Unknown' }}</p>
        <p><strong>Created:</strong> {{ $announcement->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Last updated:</strong> {{ $announcement->updated_at->format('Y-m-d H:i') }}</p>
        <hr>
        <div style="white-space: pre-line;">{{ $announcement->content }}</div>
        <div class="content-media-grid">
            @forelse ($announcement->media as $attachment)
                <div>
                    @if ($attachment->kind === 'image' && $attachment->url())
                        <img src="{{ $attachment->url() }}" alt="{{ $announcement->title }} attachment"
                            style="width: 100%; max-height: 320px; object-fit: contain;">
                    @elseif ($attachment->kind === 'video' && $attachment->storage_path && $attachment->url())
                        <video src="{{ $attachment->url() }}" controls preload="metadata"
                            style="width: 100%; max-height: 320px;"></video>
                    @elseif ($attachment->url())
                        <a href="{{ $attachment->url() }}" target="_blank" rel="noopener noreferrer">
                            Open attached video
                        </a>
                    @else
                        <p class="text-muted">This attachment is unavailable.</p>
                    @endif
                    <p class="text-muted">{{ ucfirst($attachment->kind) }} · {{ $attachment->sort_order + 1 }}</p>
                </div>
            @empty
                @if ($announcement->thumbnailUrl())
                    <img src="{{ $announcement->thumbnailUrl() }}" alt="{{ $announcement->title }}"
                        style="max-width: 320px; max-height: 320px; object-fit: contain;">
                @else
                    <p class="text-muted">No attachments have been added.</p>
                @endif
            @endforelse
        </div>
    </div></section>
@endsection
