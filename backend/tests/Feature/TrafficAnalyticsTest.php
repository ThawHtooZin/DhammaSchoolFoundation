<?php

namespace Tests\Feature;

use App\Models\ManagementAccount;
use App\Services\CountryLookup;
use App\Services\TrafficAnalytics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class TrafficAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = sys_get_temp_dir().'/dsf-traffic-'.bin2hex(random_bytes(8));
        mkdir($this->directory);
        config([
            'traffic.country_index' => $this->directory.'/countries.idx',
            'cors.allowed_origins' => ['https://example.com'],
        ]);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->directory.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($this->directory);
        parent::tearDown();
    }

    public function test_import_and_lookup_support_ipv4_ipv6_and_unknown_ranges(): void
    {
        $file = $this->directory.'/countries.csv';
        file_put_contents($file, "1.0.0.0,1.0.0.255,MM\n2.0.0.0,2.0.0.255,TH\n2001:db8::,2001:db8::ffff,MM\n");
        $this->artisan('traffic:import-countries', ['path' => $file])->assertSuccessful();
        $lookup = app(CountryLookup::class);
        $this->assertSame(['code' => 'MM', 'name' => 'Myanmar'], $lookup->find('1.0.0.255'));
        $this->assertSame(['code' => 'MM', 'name' => 'Myanmar'], $lookup->find('2001:db8::1'));
        $this->assertNull($lookup->find('3.0.0.1'));
        $this->assertNull($lookup->find('invalid'));
    }

    public function test_invalid_import_preserves_previous_index(): void
    {
        $file = $this->directory.'/countries.csv';
        file_put_contents($file, "1.0.0.0,1.0.0.255,MM\n");
        $this->artisan('traffic:import-countries', ['path' => $file])->assertSuccessful();
        file_put_contents($file, "2.0.0.0,2.0.0.255,TH\n1.0.0.0,1.0.0.255,MM\n");
        $this->artisan('traffic:import-countries', ['path' => $file])->assertFailed();
        $this->assertSame('MM', app(CountryLookup::class)->find('1.0.0.1')['code']);
    }

    public function test_collection_uses_server_ip_and_rejects_other_origins(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.8'])
            ->postJson('/api/site-analytics/views', ['ip_address' => '1.2.3.4'], ['Origin' => 'https://example.com', 'X-Forwarded-For' => '1.2.3.4'])
            ->assertNoContent();
        $this->assertDatabaseHas('traffic_views', ['ip_address' => '203.0.113.8', 'country_code' => null]);
        $this->postJson('/api/site-analytics/views', [], ['Origin' => 'https://other.example'])
            ->assertForbidden();
        $this->assertDatabaseCount('traffic_views', 1);
    }

    public function test_dashboard_and_log_are_restricted_and_summaries_include_unknown(): void
    {
        DB::table('traffic_views')->insert([
            ['ip_address' => '1.0.0.1', 'country_code' => 'MM', 'country_name' => 'Myanmar', 'created_at' => now()],
            ['ip_address' => '1.0.0.2', 'country_code' => null, 'country_name' => null, 'created_at' => now()],
        ]);
        $this->get(route('admin.traffic-logs.index'))->assertRedirect(route('admin.login'));
        $account = ManagementAccount::create(['name' => 'Admin', 'email' => 'traffic@example.com', 'password' => 'test-password']);
        $account->givePermissionTo(Permission::findOrCreate('users.view', 'management'));
        $this->actingAs($account, 'management')->get(route('admin.traffic-logs.index'))->assertForbidden();
        $account->givePermissionTo(Permission::findOrCreate('analytics.view', 'management'));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Myanmar')->assertSee('Unknown');
        $this->get(route('admin.traffic-logs.index'))->assertForbidden();
        $account->givePermissionTo(Permission::findOrCreate('traffic-ips.view', 'management'));
        $this->get(route('admin.traffic-logs.index'))->assertOk()->assertSee('1.0.0.1')->assertSee('1.0.0.2');
        $this->assertSame(2, app(TrafficAnalytics::class)->summary(30)['total']);
    }

    public function test_cleanup_removes_only_expired_records(): void
    {
        DB::table('traffic_views')->insert([
            ['ip_address' => '1.0.0.1', 'created_at' => now()->subDays(31)],
            ['ip_address' => '1.0.0.2', 'created_at' => now()->subDays(29)],
        ]);
        $this->assertSame(1, app(TrafficAnalytics::class)->prune());
        $this->assertDatabaseMissing('traffic_views', ['ip_address' => '1.0.0.1']);
        $this->assertDatabaseHas('traffic_views', ['ip_address' => '1.0.0.2']);
    }
}
