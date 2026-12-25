@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @if ($analyticsStatus !== 'hidden')
        @include('admin.traffic-panel')
        <section class="analytics-panel" aria-labelledby="analytics-title">
            <div class="analytics-heading">
                <div>
                    <p class="analytics-eyebrow">Website insights</p>
                    <h1 id="analytics-title">Website analytics</h1>
                    <p>Google Analytics · dhammaschoolfoundation.org</p>
                </div>
                <nav class="analytics-ranges" aria-label="Analytics date range">
                    @foreach ([7, 30, 90] as $range)
                        <a href="{{ route('admin.dashboard', ['days' => $range]) }}"
                            @if ($days === $range) aria-current="true" @endif>{{ $range }} days</a>
                    @endforeach
                </nav>
            </div>
            @if ($analyticsStatus === 'unconfigured')
                <p class="analytics-notice" role="status">Connect Google Analytics to see website traffic here. Set the Analytics property, web stream, and server credentials in the backend environment.</p>
            @elseif ($analyticsStatus === 'unavailable')
                <p class="analytics-notice" role="status">Google Analytics reports are temporarily unavailable. Check the server configuration and Analytics access, then try again.</p>
            @else
                <div class="analytics-metrics">
                    @foreach (['Active users' => $report['users'], 'Sessions' => $report['sessions'], 'Page views' => $report['views'], 'Active in last 30 min' => $liveUsers] as $label => $value)
                        <div class="analytics-metric">
                            <span>{{ $label }}</span>
                            <strong>{{ $value === null ? '—' : number_format($value) }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="analytics-chart">
                    <h2>Page views over time</h2>
                    @if (count($report['trend']) > 0)
                        @php
                            $trend = $report['trend'];
                            $firstDate = DateTimeImmutable::createFromFormat('!Ymd', $trend[0]['date']);
                            $lastDate = DateTimeImmutable::createFromFormat('!Ymd', $trend[count($trend) - 1]['date']);
                            $start = $firstDate->getTimestamp();
                            $span = max(1, $lastDate->getTimestamp() - $start);
                            $maximum = max(1, ...array_column($trend, 'views'));
                            $points = [];
                            foreach ($trend as $point) {
                                $timestamp = DateTimeImmutable::createFromFormat('!Ymd', $point['date'])->getTimestamp();
                                $points[] = round(12 + 576 * ($timestamp - $start) / $span, 2).','.round(148 - 132 * $point['views'] / $maximum, 2);
                            }
                        @endphp
                        <svg viewBox="0 0 600 160" preserveAspectRatio="none" role="img" aria-label="Daily page views, peak {{ number_format($maximum) }}">
                            <path d="M12 16 H588 M12 82 H588 M12 148 H588" stroke="#e3e9e5" stroke-width="1" fill="none" vector-effect="non-scaling-stroke"/>
                            <polyline points="{{ implode(' ', $points) }}" fill="none" stroke="#16804b" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                        </svg>
                        <div class="analytics-chart-labels"><span>{{ $firstDate->format('M j') }}</span><span>{{ $lastDate->format('M j') }}</span></div>
                    @else
                        <p>No page views recorded for this period.</p>
                    @endif
                </div>
                <div class="analytics-breakdowns">
                    @foreach (['Most visited pages' => $report['pages'], 'Traffic channels' => $report['sources']] as $heading => $rows)
                        <div class="analytics-chart">
                            <h2>{{ $heading }}</h2>
                            @forelse ($rows as $row)
                                <div class="analytics-row"><span>{{ $row['name'] }}</span><strong>{{ number_format($row['views']) }} views</strong></div>
                            @empty
                                <p>No data for this period.</p>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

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

@push('styles')
    <style>
        .analytics-panel { margin-bottom: 32px; }
        .analytics-heading, .analytics-ranges, .analytics-row, .analytics-chart-labels { display: flex; align-items: center; gap: 12px; }
        .analytics-heading { justify-content: space-between; flex-wrap: wrap; margin-bottom: 18px; }
        .analytics-heading h1 { font-size: 28px; line-height: 1.2; margin: 3px 0; color: #173c29; letter-spacing: -.035em; }
        .analytics-heading p { margin: 0; color: #647067; }
        .analytics-heading .analytics-eyebrow { color: #126b36; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .12em; }
        .analytics-ranges { gap: 3px; padding: 4px; background: #e4ebe6; border-radius: 10px; }
        .analytics-ranges a { padding: 6px 12px; border-radius: 7px; color: #355442; font-weight: 600; }
        .analytics-ranges a[aria-current] { background: #126b36; color: white; }
        .analytics-metrics, .analytics-breakdowns { display: grid; gap: 12px; }
        .analytics-metrics { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .analytics-breakdowns { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 12px; }
        .analytics-metric, .analytics-chart, .analytics-notice { background: white; border: 1px solid #dce5de; border-radius: 12px; padding: 18px; }
        .analytics-metric { display: grid; gap: 8px; }
        .analytics-metric span, .analytics-chart p, .analytics-chart-labels { color: #647067; }
        .analytics-metric strong { font-size: 28px; line-height: 1.2; color: #126b36; }
        .analytics-chart { margin-top: 12px; min-width: 0; }
        .analytics-chart h2 { margin: 0 0 12px; font-size: 16px; color: #173c29; }
        .analytics-chart svg { display: block; width: 100%; height: 170px; }
        .analytics-chart-labels, .analytics-row { justify-content: space-between; }
        .analytics-chart-labels { font-size: 12px; }
        .analytics-breakdowns .analytics-chart { margin-top: 0; }
        .analytics-row { padding: 8px 0; border-top: 1px solid #edf1ed; overflow-wrap: anywhere; }
        .analytics-row strong { flex-shrink: 0; font-size: 12px; color: #126b36; }
        .analytics-ranges a:focus-visible { outline: 2px solid #126b36; outline-offset: 2px; }
        @media (max-width: 900px) { .analytics-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .analytics-breakdowns { grid-template-columns: 1fr; } }
    </style>
@endpush
