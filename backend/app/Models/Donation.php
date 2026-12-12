<?php

namespace App\Models;

use App\Enums\DonationStatus;
use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'idempotency_key',
    'request_hash',
    'user_id',
    'payment_method_id',
    'donor_name',
    'email',
    'phone',
    'amount',
    'message',
    'slip_image',
    'language',
    'status',
    'reviewed_by',
    'reviewed_at',
    'rejection_reason',
])]
#[Hidden(['idempotency_key', 'request_hash', 'slip_image'])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'status' => DonationStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class)->withTrashed();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(ManagementAccount::class, 'reviewed_by');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(DonationCertificate::class);
    }
}
