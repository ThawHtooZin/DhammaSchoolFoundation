<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TrafficAnalytics
{
    public function __construct(private CountryLookup $countries) {}

    public function record(string $ip): void
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return;
        }

        $country = $this->countries->find($ip);
        DB::table('traffic_views')->insert([
            'ip_address' => $ip,
            'country_code' => $country['code'] ?? null,
            'country_name' => $country['name'] ?? null,
            'created_at' => now(),
        ]);
    }

    /** @return array{total: int, countries: array<int, array{code: ?string, name: string, views: int}>} */
    public function summary(int $days): array
    {
        $days = in_array($days, [7, 30], true) ? $days : 30;
        $rows = DB::table('traffic_views')
            ->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->select('country_code', 'country_name')
            ->selectRaw('COUNT(*) as views')
            ->groupBy('country_code', 'country_name')
            ->orderByDesc('views')
            ->orderBy('country_name')
            ->get()
            ->map(fn ($row) => [
                'code' => $row->country_code,
                'name' => $row->country_name ?? 'Unknown',
                'views' => (int) $row->views,
            ])->all();

        return ['total' => array_sum(array_column($rows, 'views')), 'countries' => $rows];
    }

    public function logs(): LengthAwarePaginator
    {
        return DB::table('traffic_views')
            ->where('created_at', '>=', now()->subDays(30))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(50);
    }

    public function prune(): int
    {
        return DB::table('traffic_views')->where('created_at', '<', now()->subDays(30))->delete();
    }
}
