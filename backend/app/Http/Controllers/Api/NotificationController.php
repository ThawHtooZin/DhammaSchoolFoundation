<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DonationNotificationResource;
use App\Models\DonationCertificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(20);
        $donationIds = $notifications->getCollection()
            ->map(fn ($notification): ?int => isset($notification->data['donation_id']) ? (int) $notification->data['donation_id'] : null)
            ->filter()
            ->unique()
            ->values();
        $certificateIds = DonationCertificate::query()
            ->whereIn('donation_id', $donationIds)
            ->pluck('id', 'donation_id');

        $notifications->getCollection()->each(function ($notification) use ($certificateIds): void {
            $data = $notification->data;
            $certificateId = $certificateIds->get($data['donation_id'] ?? null);

            if (($data['status'] ?? null) === 'approved' && $certificateId) {
                $previewUrls = [];
                $downloadUrls = [];

                foreach (['my', 'en'] as $language) {
                    $previewUrls[$language] = URL::temporarySignedRoute(
                        'certificates.donations.show',
                        now()->addDays(90),
                        ['certificate' => $certificateId, 'language' => $language],
                    );
                    $downloadUrls[$language] = URL::temporarySignedRoute(
                        'certificates.donations.download',
                        now()->addDays(90),
                        ['certificate' => $certificateId, 'language' => $language],
                    );
                }

                $defaultLanguage = ($data['language'] ?? 'my') === 'en' ? 'en' : 'my';
                $data['certificate_preview_urls'] = $previewUrls;
                $data['certificate_download_urls'] = $downloadUrls;
                $data['certificate_preview_url'] = $previewUrls[$defaultLanguage];
                $data['certificate_download_url'] = $downloadUrls[$defaultLanguage];
                $notification->setAttribute('data', $data);
            }
        });

        return DonationNotificationResource::collection($notifications);
    }

    public function markRead(Request $request, string $notification): JsonResponse
    {
        $record = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $record->markAsRead();

        return response()->json(['data' => ['id' => $record->id, 'read_at' => $record->fresh()->read_at?->toISOString()]]);
    }
}
