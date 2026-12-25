<section class="mb-10" aria-labelledby="traffic-title">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-5">
        <div>
            <p class="mb-2 text-xs font-semibold tracking-[0.18em] text-dsf uppercase">Website insights</p>
            <h2 id="traffic-title" class="m-0 text-3xl font-semibold tracking-tight text-ink">Website traffic</h2>
            <p class="mt-2 mb-0 text-sm text-muted">Consented page views recorded by DSF.</p>
        </div>
        <nav aria-label="Traffic date range" class="flex gap-1 border border-rule bg-paper p-1">
            @foreach ([7, 30] as $range)
                <a href="{{ route('admin.dashboard', ['traffic_days' => $range]) }}"
                   class="px-3 py-2 text-sm font-semibold no-underline {{ $trafficDays === $range ? 'bg-dsf text-white' : 'text-ink hover:bg-surface' }}"
                   @if ($trafficDays === $range) aria-current="true" @endif>{{ $range }} days</a>
            @endforeach
        </nav>
    </div>
    @if ($trafficUnavailable)
        <p role="status" class="border border-rule bg-surface p-4 text-muted">Website traffic is temporarily unavailable.</p>
    @else
        <div class="grid gap-px border border-rule bg-rule lg:grid-cols-[minmax(12rem,1fr)_minmax(0,2fr)]">
            <div class="bg-surface p-6">
                <p class="m-0 text-sm font-semibold text-muted">Total page views</p>
                <p class="mt-3 mb-0 text-5xl font-semibold tracking-tight text-ink">{{ number_format($trafficSummary['total']) }}</p>
                @can('traffic-ips.view')
                    <a class="mt-6 inline-block text-sm font-semibold text-dsf underline underline-offset-4" href="{{ route('admin.traffic-logs.index') }}">View IP log</a>
                @endcan
            </div>
            <div class="bg-surface p-6">
                <h3 class="mt-0 mb-4 text-lg font-semibold text-ink">Views by country</h3>
                @unless ($countryIndexReady)
                    <p role="status" class="text-sm text-muted">Country lookup is not configured. Import the local country database to resolve new views.</p>
                @endunless
                <div class="max-h-96 overflow-y-auto">
                @forelse ($trafficSummary['countries'] as $country)
                    <div class="border-t border-rule py-3">
                        <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                            <span class="font-medium text-ink">{{ $country['name'] }}</span>
                            <span class="tabular-nums text-muted">{{ number_format($country['views']) }}</span>
                        </div>
                        <div class="h-1.5 bg-paper" aria-hidden="true">
                            <div class="h-full bg-dsf" style="width: {{ $trafficSummary['total'] > 0 ? round(100 * $country['views'] / $trafficSummary['total'], 2) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted">No page views recorded for this period.</p>
                @endforelse
                </div>
                <a class="mt-3 inline-block text-xs text-muted underline" href="https://db-ip.com/">IP Geolocation by DB-IP</a>
            </div>
        </div>
    @endif
</section>
