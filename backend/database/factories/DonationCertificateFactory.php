<?php

namespace Database\Factories;

use App\Models\Donation;
use App\Models\DonationCertificate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DonationCertificate>
 */
class DonationCertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donation_id' => Donation::factory(),
            'certificate_number' => 'DSF-'.strtoupper(Str::random(12)),
            'issued_at' => now(),
        ];
    }
}
