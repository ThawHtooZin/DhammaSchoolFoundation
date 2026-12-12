<?php

namespace App\Models;

use App\Support\PaymentMethodBankCatalog;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['provider_name', 'logo_path', 'account_name', 'phone_number', 'is_active'])]
class PaymentMethod extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function bankDetails(): array
    {
        return PaymentMethodBankCatalog::get($this->provider_name);
    }
}
