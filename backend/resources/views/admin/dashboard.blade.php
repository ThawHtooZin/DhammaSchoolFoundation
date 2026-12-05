@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Welcome to DSF Admin</h1>
            <p>Manage public user records and administrator access from one place.</p>
        </div>
    </div>

    <div class="form-grid">
        @can('users.view')
            <a class="card card-body" href="{{ route('admin.users.index') }}">
                <span class="badge">User Management</span>
                <h2>User Management</h2>
                <p class="text-muted">Search, review, and edit allowed account details.</p>
            </a>
        @endcan
        @can('management-accounts.view')
            <a class="card card-body" href="{{ route('admin.management-accounts.index') }}">
                <span class="badge">Admin Management</span>
                <h2>Admin Management</h2>
                <p class="text-muted">Manage the administrator accounts that can access this dashboard.</p>
            </a>
        @endcan
        @can('roles.view')
            <a class="card card-body" href="{{ route('admin.roles.index') }}">
                <span class="badge">Roles</span>
                <h2>Roles</h2>
                <p class="text-muted">Group dashboard permissions and assign them to admin accounts.</p>
            </a>
        @endcan
        @can('announcements.view')
            <a class="card card-body" href="{{ route('admin.announcements.index') }}">
                <span class="badge">Announcements</span>
                <h2>Announcements</h2>
                <p class="text-muted">Create and manage announcements for users.</p>
            </a>
        @endcan
        @can('activities.view')
            <a class="card card-body" href="{{ route('admin.activities.index') }}">
                <span class="badge">Activities</span>
                <h2>Activities</h2>
                <p class="text-muted">Manage activity images and external video links.</p>
            </a>
        @endcan
    </div>
@endsection
