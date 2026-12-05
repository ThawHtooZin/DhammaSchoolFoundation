@extends('admin.layouts.app')

@section('title', 'Activities')
@section('page-title', 'Activities')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Activities</h1>
            <p>Manage activity images and external video links.</p>
        </div>
        @can('activities.create')
            <a class="button button-primary" href="{{ route('admin.activities.create') }}">Add activity</a>
        @endcan
    </div>

    <section class="card">
        <form class="filter-row" method="GET" action="{{ route('admin.activities.index') }}">
            <div class="form-field">
                <label for="activity-search">Search activities</label>
                <input class="form-control" id="activity-search" name="search"
                    value="{{ $filters['search'] ?? '' }}" maxlength="255">
            </div>
            <button class="button" type="submit">Search</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td>
                                @if ($activity->type === 'image' && $activity->mediaUrl())
                                    <img src="{{ $activity->mediaUrl() }}" alt=""
                                        style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px;">
                                @endif
                                <a href="{{ route('admin.activities.show', $activity) }}">{{ $activity->title }}</a>
                            </td>
                            <td>{{ ucfirst($activity->type) }}</td>
                            <td><span class="badge">{{ $activity->status ? 'Active' : 'Inactive' }}</span></td>
                            <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                            <td class="actions">
                                <a class="button" href="{{ route('admin.activities.show', $activity) }}">View</a>
                                @can('activities.update')
                                    <a class="button" href="{{ route('admin.activities.edit', $activity) }}">Edit</a>
                                @endcan
                                @can('activities.activate')
                                    <form method="POST" action="{{ route('admin.activities.activation', $activity) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $activity->status ? '0' : '1' }}">
                                        <button class="button" type="submit">
                                            {{ $activity->status ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endcan
                                @can('activities.delete')
                                    <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}"
                                        onsubmit="return confirm('Delete this activity?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">No activities found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $activities->links() }}</div>
    </section>
@endsection
