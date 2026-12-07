@extends('admin.layouts.app')

@section('title', $activity->title)
@section('page-title', 'Activity details')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $activity->title }}</h1>
            <p>
                <span class="badge">{{ ucfirst($activity->type) }}</span>
                <span class="badge">{{ $activity->status ? 'Active' : 'Inactive' }}</span>
            </p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('admin.activities.index') }}">Back to activities</a>
            @can('activities.update')
                <a class="button button-primary" href="{{ route('admin.activities.edit', $activity) }}">Edit activity</a>
            @endcan
            @can('activities.activate')
                <form method="POST" action="{{ route('admin.activities.activation', $activity) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $activity->status ? '0' : '1' }}">
                    <button class="button" type="submit">
                        {{ $activity->status ? 'Deactivate activity' : 'Activate activity' }}
                    </button>
                </form>
            @endcan
            @can('activities.delete')
                <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}"
                    onsubmit="return confirm('Delete this activity?')">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete activity</button>
                </form>
            @endcan
        </div>
    </div>
    <section class="card"><div class="card-body">
        @if ($activity->description)
            <p style="white-space: pre-line;">{{ $activity->description }}</p>
        @endif
        <p><strong>Created:</strong> {{ $activity->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Last updated:</strong> {{ $activity->updated_at->format('Y-m-d H:i') }}</p>
        <div class="content-media-grid">
            @forelse ($activity->media as $attachment)
                <div>
                    @if ($attachment->kind === 'image' && $attachment->url())
                        <img src="{{ $attachment->url() }}" alt="{{ $activity->title }} attachment"
                            style="width: 100%; max-height: 320px; object-fit: contain;">
                    @elseif ($attachment->kind === 'video' && $attachment->storage_path && $attachment->url())
                        <video src="{{ $attachment->url() }}" controls preload="metadata"
                            style="width: 100%; max-height: 320px;"></video>
                    @elseif ($attachment->url())
                        <a href="{{ $attachment->url() }}" target="_blank" rel="noopener noreferrer">
                            {{ $attachment->url() }}
                        </a>
                    @else
                        <p class="text-muted">This attachment is unavailable.</p>
                    @endif
                    <p class="text-muted">{{ ucfirst($attachment->kind) }} · {{ $attachment->sort_order + 1 }}</p>
                </div>
            @empty
                @if ($activity->type === 'image' && $activity->mediaUrl())
                    <img src="{{ $activity->mediaUrl() }}" alt="{{ $activity->title }}"
                        style="max-width: 480px; max-height: 360px; object-fit: contain;">
                @elseif ($activity->type === 'video' && $activity->mediaUrl())
                    <p><strong>External video:</strong>
                        <a href="{{ $activity->mediaUrl() }}" target="_blank" rel="noopener noreferrer">
                            {{ $activity->mediaUrl() }}
                        </a>
                    </p>
                @else
                    <p class="text-muted">No media has been added.</p>
                @endif
            @endforelse
        </div>
    </div></section>
@endsection
