@extends('admin.layouts.app')

@section('title', 'Website IP log')
@section('page-title', 'Website IP log')

@section('content')
    <div class="mb-6 border-b border-rule pb-5">
        <a class="text-sm font-semibold text-dsf underline underline-offset-4" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
        <h1 class="mt-4 mb-1 text-3xl font-semibold tracking-tight text-ink">Website IP log</h1>
        <p class="m-0 text-sm text-muted">Recent consented page views. IP records are retained for 30 days.</p>
    </div>
    <div class="overflow-x-auto border border-rule bg-surface">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-rule bg-paper text-muted">
                <tr><th class="p-4">Time (UTC)</th><th class="p-4">IP address</th><th class="p-4">Country</th></tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr class="border-b border-rule">
                        <td class="whitespace-nowrap p-4">{{ $log->created_at }}</td>
                        <td class="p-4 font-mono">{{ $log->ip_address }}</td>
                        <td class="p-4">{{ $log->country_name ?? 'Unknown' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-4 text-muted">No IP records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $logs->links() }}</div>
    <a class="mt-4 inline-block text-xs text-muted underline" href="https://db-ip.com/">IP Geolocation by DB-IP</a>
@endsection
