@extends('admin.layouts.app')
@section('title', 'Organization Chart')
@section('page-title', 'Organization Chart')
@section('content')
    <div class="page-heading">
        <div><h1>Organization Chart</h1><p>Arrange groups and the members inside each group.</p></div>
        @can('organization-chart.create')<a class="button button-primary" href="{{ route('admin.organization-chart.groups.create') }}">Add group</a>@endcan
    </div>
    @can('organization-chart.reorder')<p class="text-muted">Drag the handles or use the arrows. Save each list after changing its order.</p>@endcan
    <div class="directory-list" data-sort-list data-sort-form="group-order">
        @forelse($groups as $group)
            <section class="card directory-section" data-sort-item>
                <div class="card-body">
                    <div class="directory-row directory-group-heading">
                        @can('organization-chart.reorder')
                            @include('admin.layouts.directory-sort-controls', ['item' => $group, 'formId' => 'group-order'])
                        @endcan
                        <div class="directory-row-text"><h2>{{ $group->name }}</h2><small>{{ $group->members->count() }} members</small></div>
                        <div class="actions">
                            @can('organization-chart.update')<a class="button" href="{{ route('admin.organization-chart.groups.edit', $group) }}">Edit group</a>@endcan
                            @can('organization-chart.delete')
                                <form method="POST" action="{{ route('admin.organization-chart.groups.destroy', $group) }}" onsubmit="return confirm('Delete this group?')">
                                    @csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                    <details open class="directory-members">
                        <summary>Members ({{ $group->members->count() }})</summary>
                        <div class="directory-list" data-sort-list data-sort-form="member-order-{{ $group->id }}">
                            @forelse($group->members as $member)
                                <div class="directory-row" data-sort-item>
                                    @can('organization-chart.reorder')
                                        @include('admin.layouts.directory-sort-controls', ['item' => $member, 'formId' => 'member-order-'.$group->id])
                                    @endcan
                                    @if($member->photo_path)
                                        <img class="directory-avatar" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($member->photo_path) }}" alt="">
                                    @else
                                        <span class="directory-avatar directory-placeholder" aria-hidden="true">—</span>
                                    @endif
                                    <div class="directory-row-text"><strong>{{ $member->name }}</strong></div>
                                    <div class="actions">
                                        @can('organization-chart.update')<a class="button" href="{{ route('admin.organization-chart.members.edit', $member) }}">Edit</a>@endcan
                                        @can('organization-chart.delete')
                                            <form method="POST" action="{{ route('admin.organization-chart.members.destroy', $member) }}" onsubmit="return confirm('Delete this member?')">
                                                @csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No members yet.</p>
                            @endforelse
                        </div>
                        <div class="directory-save-order">
                            @can('organization-chart.create')<a class="button" href="{{ route('admin.organization-chart.members.create', $group) }}">Add member</a>@endcan
                            @can('organization-chart.reorder')
                                @if($group->members->isNotEmpty())
                                    <form id="member-order-{{ $group->id }}" method="POST" action="{{ route('admin.organization-chart.members.reorder', $group) }}">
                                        @csrf
                                        <button class="button button-primary" type="submit" data-sort-save disabled>Save member order</button>
                                        <span class="text-muted" data-sort-status role="status"></span>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </details>
                </div>
            </section>
        @empty
            <section class="card"><div class="card-body"><p class="text-muted">Add a group to start the chart.</p></div></section>
        @endforelse
    </div>
    @can('organization-chart.reorder')
        @if($groups->isNotEmpty())
            <form id="group-order" class="directory-save-order" method="POST" action="{{ route('admin.organization-chart.groups.reorder') }}">
                @csrf
                <button class="button button-primary" type="submit" data-sort-save disabled>Save group order</button>
                <span class="text-muted" data-sort-status role="status"></span>
            </form>
        @endif
    @endcan
@endsection
