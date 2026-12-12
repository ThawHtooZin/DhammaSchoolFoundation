<?php

namespace Database\Factories;

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'idempotency_key' => (string) Str::uuid(),
            'request_hash' => hash('sha256', fake()->uuid()),
            'user_id' => null,
            'payment_method_id' => PaymentMethod::factory(),
            'donor_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->optional()->numerify('09########'),
            'amount' => fake()->numberBetween(1000, 1000000),
            'message' => fake()->optional()->sentence(),
            'slip_image' => 'donation-slips/'.fake()->uuid().'.jpg',
            'language' => 'en',
            'status' => DonationStatus::Pending,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ];
    }
}
