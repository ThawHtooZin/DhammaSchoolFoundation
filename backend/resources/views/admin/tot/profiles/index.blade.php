@extends('admin.layouts.app')
@section('title', 'ToT Teachers')
@section('page-title', 'ToT Teachers')
@section('content')
    <div class="page-heading">
        <div><h1>ToT Teachers</h1><p>Manage the two sections shown on the ToT information page.</p></div>
    </div>
    @foreach(['technician' => 'Technicians', 'instructor' => 'Instructors'] as $type => $label)
        @php($items = $profiles->get($type, collect()))
        @php($formId = 'profile-order-'.$type)
        <section class="card directory-section">
            <div class="card-body">
                <div class="page-heading">
                    <div><h2>{{ $label }}</h2><p>{{ $items->count() }} profiles</p></div>
                    @can('tot-profiles.create')
                        <a class="button button-primary" href="{{ route('admin.tot.profiles.create', ['type' => $type]) }}">Add {{ $type }}</a>
                    @endcan
                </div>
                @can('tot-profiles.reorder')<p class="text-muted">Drag the handles or use the arrows, then save the order.</p>@endcan
                <div class="directory-list" data-sort-list data-sort-form="{{ $formId }}">
                    @forelse($items as $profile)
                        <div class="directory-row" data-sort-item>
                            @can('tot-profiles.reorder')
                                @include('admin.layouts.directory-sort-controls', ['item' => $profile, 'formId' => $formId])
                            @endcan
                            @if($profile->photo_path)
                                <img class="directory-avatar" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}" alt="">
                            @else
                                <span class="directory-avatar directory-placeholder" aria-hidden="true">—</span>
                            @endif
                            <div class="directory-row-text"><strong>{{ $profile->name }}</strong><small>{{ $profile->position }}</small></div>
                            <div class="actions">
                                @can('tot-profiles.update')<a class="button" href="{{ route('admin.tot.profiles.edit', $profile) }}">Edit</a>@endcan
                                @can('tot-profiles.delete')
                                    <form method="POST" action="{{ route('admin.tot.profiles.destroy', $profile) }}" onsubmit="return confirm('Delete this teacher?')">
                                        @csrf @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No profiles in this section yet.</p>
                    @endforelse
                </div>
                @can('tot-profiles.reorder')
                    @if($items->isNotEmpty())
                        <form id="{{ $formId }}" class="directory-save-order" method="POST" action="{{ route('admin.tot.profiles.reorder', $type) }}">
                            @csrf
                            <button class="button button-primary" type="submit" data-sort-save disabled>Save order</button>
                            <span class="text-muted" data-sort-status role="status"></span>
                        </form>
                    @endif
                @endcan
            </div>
        </section>
    @endforeach
@endsection
