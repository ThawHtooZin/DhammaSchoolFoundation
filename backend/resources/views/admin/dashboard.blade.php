@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <section class="mb-10 max-w-4xl border-b border-ink pb-8">
        <p class="mb-3 text-xs font-semibold tracking-[0.18em] text-dsf uppercase">Administration / Overview</p>
        <h1 class="m-0 text-4xl leading-tight font-semibold tracking-tight text-ink sm:text-5xl">Welcome to DSF Admin</h1>
        <p class="mt-4 mb-0 max-w-2xl text-base leading-7 text-muted">Manage public user records and administrator access from one place.</p>
    </section>

    <div class="grid grid-cols-1 gap-px border border-rule bg-rule sm:grid-cols-2 xl:grid-cols-3">
        @can('users.view')
            <a class="group flex min-h-52 flex-col justify-between bg-surface p-6 no-underline transition-colors hover:bg-paper focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" href="{{ route('admin.users.index') }}">
                <div class="flex items-center justify-between gap-4">
                    <span class="badge">User Management</span>
                    <span class="text-xl text-dsf transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true">↗</span>
                </div>
                <div class="mt-10">
                    <h2 class="m-0 text-xl font-semibold tracking-tight text-ink">User Management</h2>
                    <p class="mt-2 mb-0 text-sm leading-6 text-muted">Search, review, and edit allowed account details.</p>
                </div>
            </a>
        @endcan
        @can('management-accounts.view')
            <a class="group flex min-h-52 flex-col justify-between bg-surface p-6 no-underline transition-colors hover:bg-paper focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" href="{{ route('admin.management-accounts.index') }}">
                <div class="flex items-center justify-between gap-4">
                    <span class="badge">Admin Management</span>
                    <span class="text-xl text-dsf transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true">↗</span>
                </div>
                <div class="mt-10">
                    <h2 class="m-0 text-xl font-semibold tracking-tight text-ink">Admin Management</h2>
                    <p class="mt-2 mb-0 text-sm leading-6 text-muted">Manage the administrator accounts that can access this dashboard.</p>
                </div>
            </a>
        @endcan
        @can('roles.view')
            <a class="group flex min-h-52 flex-col justify-between bg-surface p-6 no-underline transition-colors hover:bg-paper focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" href="{{ route('admin.roles.index') }}">
                <div class="flex items-center justify-between gap-4">
                    <span class="badge">Roles</span>
                    <span class="text-xl text-dsf transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true">↗</span>
                </div>
                <div class="mt-10">
                    <h2 class="m-0 text-xl font-semibold tracking-tight text-ink">Roles</h2>
                    <p class="mt-2 mb-0 text-sm leading-6 text-muted">Group dashboard permissions and assign them to admin accounts.</p>
                </div>
            </a>
        @endcan
        @can('announcements.view')
            <a class="group flex min-h-52 flex-col justify-between bg-surface p-6 no-underline transition-colors hover:bg-paper focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" href="{{ route('admin.announcements.index') }}">
                <div class="flex items-center justify-between gap-4">
                    <span class="badge">Announcements</span>
                    <span class="text-xl text-dsf transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true">↗</span>
                </div>
                <div class="mt-10">
                    <h2 class="m-0 text-xl font-semibold tracking-tight text-ink">Announcements</h2>
                    <p class="mt-2 mb-0 text-sm leading-6 text-muted">Create and manage announcements for users.</p>
                </div>
            </a>
        @endcan
        @can('activities.view')
            <a class="group flex min-h-52 flex-col justify-between bg-surface p-6 no-underline transition-colors hover:bg-paper focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink" href="{{ route('admin.activities.index') }}">
                <div class="flex items-center justify-between gap-4">
                    <span class="badge">Activities</span>
                    <span class="text-xl text-dsf transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true">↗</span>
                </div>
                <div class="mt-10">
                    <h2 class="m-0 text-xl font-semibold tracking-tight text-ink">Activities</h2>
                    <p class="mt-2 mb-0 text-sm leading-6 text-muted">Manage activity images and external video links.</p>
                </div>
            </a>
        @endcan
    </div>
@endsection
