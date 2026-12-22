<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'academic_year',
    'application_date',
    'school_name',
    'village',
    'township',
    'state_region',
    'established_year',
    'class_count',
    'student_count',
    'school_address',
    'phone',
    'signatory_name',
    'signatory_role',
    'signature_path',
    'idempotency_key',
    'request_hash',
])]
#[Hidden(['signature_path', 'idempotency_key', 'request_hash'])]
class SchoolRegisterSubmission extends Model
{
    protected function casts(): array
    {
        return [
            'application_date' => 'date:Y-m-d',
            'class_count' => 'integer',
            'student_count' => 'integer',
        ];
    }

    public function rows(): HasMany
    {
        return $this->hasMany(SchoolRegisterRow::class, 'school_register_id')->orderBy('position');
    }
}
