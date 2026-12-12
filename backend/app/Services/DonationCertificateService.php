<?php

namespace App\Services;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\DonationCertificate;
use Illuminate\Support\Str;
use LogicException;

class DonationCertificateService
{
    public function issue(Donation $donation): DonationCertificate
    {
        if ($donation->status !== DonationStatus::Approved) {
            throw new LogicException('A certificate can only be issued for an approved donation.');
        }

        return DonationCertificate::query()->firstOrCreate(
            ['donation_id' => $donation->id],
            [
                'certificate_number' => 'DSF-'.now()->format('Y').'-'.Str::upper(Str::random(10)),
                'issued_at' => now(),
            ],
        );
    }
}
