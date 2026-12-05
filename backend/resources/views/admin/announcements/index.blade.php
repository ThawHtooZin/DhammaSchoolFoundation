@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Announcements</h1>
            <p>Manage announcements for your users.</p>
        </div>
        @can('announcements.create')
            <a class="button button-primary" href="{{ route('admin.announcements.create') }}">Add announcement</a>
        @endcan
    </div>

    <section class="card">
        <form class="filter-row" method="GET" action="{{ route('admin.announcements.index') }}">
            <div class="form-field">
                <label for="announcement-search">Search announcements</label>
                <input class="form-control" id="announcement-search" name="search"
                    value="{{ $filters['search'] ?? '' }}" maxlength="255">
            </div>
            <button class="button" type="submit">Search</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Publish at</th>
                        <th>Created by</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($announcements as $announcement)
                        <tr>
                            <td><a href="{{ route('admin.announcements.show', $announcement) }}">{{ $announcement->title }}</a></td>
                            <td><span class="badge">{{ $announcement->status ? 'Active' : 'Inactive' }}</span></td>
                            <td>{{ $announcement->publish_at?->format('Y-m-d H:i') ?? 'Immediately' }}</td>
                            <td>{{ $announcement->createdBy?->name ?? 'Unknown' }}</td>
                            <td>{{ $announcement->created_at->format('Y-m-d H:i') }}</td>
                            <td class="actions">
                                <a class="button" href="{{ route('admin.announcements.show', $announcement) }}">View</a>
                                @can('announcements.update')
                                    <a class="button" href="{{ route('admin.announcements.edit', $announcement) }}">Edit</a>
                                @endcan
                                @can('announcements.delete')
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                        onsubmit="return confirm('Delete this announcement?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No announcements found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $announcements->links() }}</div>
    </section>
@endsection
