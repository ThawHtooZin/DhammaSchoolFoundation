<?php

namespace Tests\Feature\Api;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\DonationCertificate;
use App\Models\User;
use App\Notifications\DonationStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationNotificationLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_slip_link_uses_the_current_request_host_and_remains_signed(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $donation = Donation::factory()->create(['user_id' => $user->id]);
        Storage::disk('local')->put($donation->slip_image, 'test slip');
        $user->notifyNow(new DonationStatusNotification($donation, null, ['database'], 'http://localhost:8000/old-slip'), ['database']);

        $response = $this->actingAs($user, 'web')
            ->getJson('http://thaws-mac-mini.local:8000/api/notifications')
            ->assertOk();

        $url = $response->json('data.0.data.slip_url');
        $this->assertIsString($url);
        $this->assertStringStartsWith('http://thaws-mac-mini.local:8000/certificates/donations/'.$donation->id.'/slip?', $url);
        $this->get($url)->assertOk();
        $this->get(str_replace('signature=', 'signature=invalid', $url))->assertForbidden();
    }

    public function test_approved_notice_exposes_both_languages_on_the_current_host(): void
    {
        $user = User::factory()->create();
        $donation = Donation::factory()->create(['user_id' => $user->id, 'status' => DonationStatus::Approved]);
        DonationCertificate::factory()->create(['donation_id' => $donation->id]);
        $user->notifyNow(new DonationStatusNotification($donation, null, ['database']), ['database']);

        $response = $this->actingAs($user, 'web')
            ->getJson('http://thaws-mac-mini.local:8000/api/notifications')
            ->assertOk();

        foreach (['my', 'en'] as $language) {
            foreach (['certificate_preview_urls', 'certificate_download_urls'] as $kind) {
                $url = $response->json("data.0.data.{$kind}.{$language}");
                $this->assertIsString($url);
                $this->assertStringStartsWith('http://thaws-mac-mini.local:8000/', $url);
                $this->get($url)->assertOk();
            }
        }
    }

    public function test_pending_notice_cannot_generate_a_link_for_another_users_donation(): void
    {
        $user = User::factory()->create();
        $otherDonation = Donation::factory()->create(['user_id' => User::factory()->create()->id]);
        $user->notifyNow(new DonationStatusNotification($otherDonation, null, ['database'], 'http://localhost:8000/old-slip'), ['database']);

        $this->actingAs($user, 'web')
            ->getJson('http://thaws-mac-mini.local:8000/api/notifications')
            ->assertOk()
            ->assertJsonPath('data.0.data.slip_url', null);
    }
}
