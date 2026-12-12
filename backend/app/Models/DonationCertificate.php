<?php

namespace App\Models;

use Database\Factories\DonationCertificateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['donation_id', 'certificate_number', 'issued_at'])]
class DonationCertificate extends Model
{
    /** @use HasFactory<DonationCertificateFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }
}
