<?php

namespace Tests\Feature;

use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class GoogleAnalyticsDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_management_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_other_management_permissions_do_not_expose_analytics(): void
    {
        Http::preventStrayRequests();
        Http::fake();
        $account = $this->accountWith('users.view');

        $this->actingAs($account, 'management')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Website analytics');

        Http::assertNothingSent();
    }

    public function test_analytics_permission_shows_setup_when_unconfigured(): void
    {
        config(['services.analytics' => ['property_id' => null, 'stream_id' => null, 'credentials_path' => null]]);
        $account = $this->accountWith('analytics.view');

        $this->actingAs($account, 'management')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Connect Google Analytics');
    }

    public function test_reports_are_scoped_cached_and_displayed(): void
    {
        $path = $this->configureCredentials();

        try {
            Http::preventStrayRequests();
            Http::fake([
                'oauth2.googleapis.com/token' => Http::response(['access_token' => 'test-token']),
                'analyticsdata.googleapis.com/*:batchRunReports' => Http::response(['reports' => [
                    ['rows' => [['metricValues' => [['value' => '12'], ['value' => '18'], ['value' => '42']]]]],
                    ['rows' => [['dimensionValues' => [['value' => '20261220']], 'metricValues' => [['value' => '42']]]]],
                    ['rows' => [['dimensionValues' => [['value' => '/shop']], 'metricValues' => [['value' => '30']]]]],
                    ['rows' => [['dimensionValues' => [['value' => 'Organic Search']], 'metricValues' => [['value' => '30']]]]],
                ]]),
                'analyticsdata.googleapis.com/*:runRealtimeReport' => Http::response([
                    'rows' => [['metricValues' => [['value' => '3']]]],
                ]),
            ]);
            $account = $this->accountWith('analytics.view');

            $this->actingAs($account, 'management')
                ->get(route('admin.dashboard', ['days' => 7]))
                ->assertOk()
                ->assertSee('Website analytics')
                ->assertSee('/shop')
                ->assertSee('Organic Search')
                ->assertSee('42')
                ->assertSee('Active in last 30 min');

            Http::assertSent(fn (Request $request): bool => str_contains($request->url(), ':batchRunReports')
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $request['requests'][0]['dimensionFilter']['filter']['stringFilter']['value'] === '456'
                && $request['requests'][0]['dateRanges'][0]['startDate'] === '6daysAgo'
            );
            $privateKey = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR)['private_key'];
            $publicKey = openssl_pkey_get_details(openssl_pkey_get_private($privateKey))['key'];
            Http::assertSent(function (Request $request) use ($publicKey): bool {
                if ($request->url() !== 'https://oauth2.googleapis.com/token') {
                    return false;
                }

                [$header, $claims, $signature] = explode('.', $request['assertion']);
                $payload = json_decode(base64_decode(strtr($claims, '-_', '+/')), true);

                return $payload['iss'] === 'analytics@example.com'
                    && $payload['scope'] === 'https://www.googleapis.com/auth/analytics.readonly'
                    && $payload['aud'] === 'https://oauth2.googleapis.com/token'
                    && openssl_verify($header.'.'.$claims, base64_decode(strtr($signature, '-_', '+/')), $publicKey, OPENSSL_ALGO_SHA256) === 1;
            });
            Http::assertSentCount(3);

            $this->get(route('admin.dashboard', ['days' => 7]))->assertOk();
            Http::assertSentCount(3);
        } finally {
            unlink($path);
            Cache::flush();
        }
    }

    public function test_google_errors_show_an_unavailable_state(): void
    {
        $path = $this->configureCredentials();

        try {
            Http::preventStrayRequests();
            Http::fake([
                'oauth2.googleapis.com/token' => Http::response(['access_token' => 'test-token']),
                'analyticsdata.googleapis.com/*' => Http::response(['error' => ['message' => 'Forbidden']], 403),
            ]);
            $account = $this->accountWith('analytics.view');

            $this->actingAs($account, 'management')
                ->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee('Google Analytics reports are temporarily unavailable')
                ->assertDontSee('Forbidden');
        } finally {
            unlink($path);
            Cache::flush();
        }
    }

    private function accountWith(string $permission): ManagementAccount
    {
        $account = ManagementAccount::create([
            'name' => 'Dashboard Admin',
            'email' => 'analytics@example.com',
            'password' => 'test-password',
        ]);
        $account->givePermissionTo(Permission::findOrCreate($permission, 'management'));

        return $account;
    }

    private function configureCredentials(): string
    {
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        openssl_pkey_export($key, $privateKey);
        $path = tempnam(sys_get_temp_dir(), 'dsf-analytics-test-');
        file_put_contents($path, json_encode([
            'type' => 'service_account',
            'client_email' => 'analytics@example.com',
            'private_key' => $privateKey,
        ], JSON_THROW_ON_ERROR));
        config(['services.analytics' => ['property_id' => '123', 'stream_id' => '456', 'credentials_path' => $path]]);

        return $path;
    }
}
