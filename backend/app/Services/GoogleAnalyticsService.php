<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleAnalyticsService
{
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const API_URL = 'https://analyticsdata.googleapis.com/v1beta/properties/';

    public function isConfigured(): bool
    {
        return $this->isNumericId(config('services.analytics.property_id'))
            && $this->isNumericId(config('services.analytics.stream_id'))
            && is_string(config('services.analytics.credentials_path'))
            && is_readable(config('services.analytics.credentials_path'))
            && is_file(config('services.analytics.credentials_path'));
    }

    /**
     * @return array<string, mixed>
     */
    public function report(int $days): array
    {
        if (! $this->isConfigured() || ! in_array($days, [7, 30, 90], true)) {
            throw new RuntimeException('Analytics is not configured.');
        }

        $property = config('services.analytics.property_id');
        $stream = config('services.analytics.stream_id');
        $cacheKey = "analytics:report:{$property}:{$stream}:{$days}";

        return Cache::remember($cacheKey, 300, function () use ($property, $stream, $days): array {
            $range = [['startDate' => ($days - 1).'daysAgo', 'endDate' => 'today']];
            $filter = ['filter' => [
                'fieldName' => 'streamId',
                'stringFilter' => ['matchType' => 'EXACT', 'value' => $stream],
            ]];
            $base = ['dateRanges' => $range, 'dimensionFilter' => $filter];
            $metric = [['name' => 'screenPageViews']];
            $ranking = [
                'metrics' => $metric,
                'orderBys' => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]],
                'limit' => '5',
            ];

            $response = Http::withToken($this->accessToken())->acceptJson()
                ->connectTimeout(3)->timeout(8)
                ->post(self::API_URL.$property.':batchRunReports', ['requests' => [
                    $base + ['metrics' => [['name' => 'activeUsers'], ['name' => 'sessions'], ...$metric]],
                    $base + ['dimensions' => [['name' => 'date']], 'metrics' => $metric, 'orderBys' => [['dimension' => ['dimensionName' => 'date']]], 'limit' => '100'],
                    $base + ['dimensions' => [['name' => 'pagePath']]] + $ranking,
                    $base + ['dimensions' => [['name' => 'sessionDefaultChannelGroup']]] + $ranking,
                ]])->throw()->json();

            $reports = $response['reports'] ?? null;
            if (! is_array($reports) || count($reports) !== 4) {
                throw new RuntimeException('Analytics returned an invalid report.');
            }

            $summary = $reports[0]['rows'][0]['metricValues'] ?? [];
            $trend = [];
            foreach ($reports[1]['rows'] ?? [] as $row) {
                $date = $row['dimensionValues'][0]['value'] ?? '';
                if (preg_match('/^\d{8}$/', $date)) {
                    $trend[] = ['date' => $date, 'views' => (int) ($row['metricValues'][0]['value'] ?? 0)];
                }
            }

            return [
                'users' => (int) ($summary[0]['value'] ?? 0),
                'sessions' => (int) ($summary[1]['value'] ?? 0),
                'views' => (int) ($summary[2]['value'] ?? 0),
                'trend' => $trend,
                'pages' => $this->ranking($reports[2]),
                'sources' => $this->ranking($reports[3]),
            ];
        });
    }

    public function realtime(): int
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Analytics is not configured.');
        }

        $property = config('services.analytics.property_id');
        $stream = config('services.analytics.stream_id');

        return Cache::remember("analytics:realtime:{$property}:{$stream}", 60, function () use ($property, $stream): int {
            $response = Http::withToken($this->accessToken())->acceptJson()
                ->connectTimeout(3)->timeout(8)
                ->post(self::API_URL.$property.':runRealtimeReport', [
                    'metrics' => [['name' => 'activeUsers']],
                    'dimensionFilter' => ['filter' => [
                        'fieldName' => 'streamId',
                        'stringFilter' => ['matchType' => 'EXACT', 'value' => $stream],
                    ]],
                ])->throw()->json();

            return (int) ($response['rows'][0]['metricValues'][0]['value'] ?? 0);
        });
    }

    /**
     * @param  array<string, mixed>  $report
     * @return array<int, array{name: string, views: int}>
     */
    private function ranking(array $report): array
    {
        return array_map(fn (array $row): array => [
            'name' => (string) ($row['dimensionValues'][0]['value'] ?? ''),
            'views' => (int) ($row['metricValues'][0]['value'] ?? 0),
        ], $report['rows'] ?? []);
    }

    private function isNumericId(mixed $value): bool
    {
        return is_string($value) && preg_match('/^\d+$/D', $value) === 1;
    }

    private function accessToken(): string
    {
        $path = config('services.analytics.credentials_path');
        $contents = @file_get_contents($path);
        $credentials = is_string($contents) ? json_decode($contents, true) : null;
        if (! is_array($credentials) || ($credentials['type'] ?? null) !== 'service_account'
            || ! is_string($credentials['client_email'] ?? null)
            || ! filter_var($credentials['client_email'], FILTER_VALIDATE_EMAIL)
            || ! is_string($credentials['private_key'] ?? null)) {
            throw new RuntimeException('Analytics credentials are invalid.');
        }

        $cacheKey = 'analytics:token:'.hash('sha256', $credentials['client_email'].$credentials['private_key']);

        return Cache::remember($cacheKey, 3000, function () use ($credentials): string {
            $now = time();
            $header = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
            $claims = $this->base64Url(json_encode([
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
                'aud' => self::TOKEN_URL,
                'iat' => $now,
                'exp' => $now + 3600,
            ], JSON_THROW_ON_ERROR));
            $unsigned = $header.'.'.$claims;
            $key = @openssl_pkey_get_private($credentials['private_key']);
            if ($key === false || ! openssl_sign($unsigned, $signature, $key, OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Analytics credentials are invalid.');
            }

            $token = Http::asForm()->acceptJson()->connectTimeout(3)->timeout(6)
                ->post(self::TOKEN_URL, [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $unsigned.'.'.$this->base64Url($signature),
                ])->throw()->json('access_token');

            if (! is_string($token) || $token === '') {
                throw new RuntimeException('Analytics authorization failed.');
            }

            return $token;
        });
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
