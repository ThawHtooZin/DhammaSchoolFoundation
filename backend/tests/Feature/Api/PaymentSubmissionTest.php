<?php

namespace Tests\Feature\Api;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_valid_slip_for_exact_order_total(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['total_amount' => 25000, 'subtotal' => 25000]);
        $method = PaymentMethod::factory()->create();
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/payment", [
            'payment_method_id' => $method->id,
            'amount' => 25000,
            'slip' => UploadedFile::fake()->image('payment.jpg'),
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending');

        $this->assertSame(OrderStatus::PaymentSubmitted, $order->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method_id' => $method->id,
            'amount' => 25000,
            'status' => PaymentStatus::Pending->value,
        ]);
        $this->assertCount(1, $order->payments()->where('status', PaymentStatus::Pending)->get());
    }

    public function test_invalid_slip_and_mismatched_amount_are_rejected_without_payment_changes(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();
        $method = PaymentMethod::factory()->create();
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/payment", [
            'payment_method_id' => $method->id,
            'amount' => $order->total_amount + 1,
            'slip' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])->assertUnprocessable();

        $this->assertSame(OrderStatus::PendingPayment, $order->fresh()->status);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_payment_amount_must_match_order_total_even_with_a_valid_slip(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create();
        $method = PaymentMethod::factory()->create();
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/payment", [
            'payment_method_id' => $method->id,
            'amount' => $order->total_amount + 1,
            'slip' => UploadedFile::fake()->image('valid-slip.jpg'),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('amount');

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_order_with_pending_attempt_rejects_an_additional_slip(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::PaymentSubmitted]);
        $method = PaymentMethod::factory()->create();
        Payment::factory()->for($order)->for($method)->create([
            'amount' => $order->total_amount,
            'status' => PaymentStatus::Pending,
        ]);
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/payment", [
            'payment_method_id' => $method->id,
            'amount' => $order->total_amount,
            'slip' => UploadedFile::fake()->image('duplicate-slip.jpg'),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('order');

        $this->assertSame(1, $order->payments()->where('status', PaymentStatus::Pending)->count());
    }

    public function test_resubmission_creates_new_pending_attempt_and_preserves_rejected_attempt(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::PaymentRejected]);
        $method = PaymentMethod::factory()->create();
        Storage::disk('local')->put('payment-slips/old.jpg', 'old slip');
        $oldPayment = Payment::factory()->for($order)->for($method)->create([
            'amount' => $order->total_amount,
            'slip_image' => 'payment-slips/old.jpg',
            'status' => PaymentStatus::Rejected,
            'rejection_reason' => 'Slip was unclear.',
        ]);
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/payment", [
            'payment_method_id' => $method->id,
            'amount' => $order->total_amount,
            'slip' => UploadedFile::fake()->image('replacement.jpg'),
        ])->assertCreated();

        $this->assertSame(PaymentStatus::Rejected, $oldPayment->fresh()->status);
        $this->assertSame('Slip was unclear.', $oldPayment->fresh()->rejection_reason);
        $this->assertSame(OrderStatus::PaymentSubmitted, $order->fresh()->status);
        $this->assertSame(2, $order->payments()->count());
        $this->assertSame(1, $order->payments()->where('status', PaymentStatus::Pending)->count());
    }
}
