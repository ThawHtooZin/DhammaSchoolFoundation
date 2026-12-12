<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'school_register_id',
    'position',
    'class_name',
    'male_student_count',
    'female_student_count',
    'total_student_count',
    'teacher_name',
    'teacher_training_status',
    'remarks',
])]
class SchoolRegisterRow extends Model
{
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'male_student_count' => 'integer',
            'female_student_count' => 'integer',
            'total_student_count' => 'integer',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SchoolRegisterSubmission::class, 'school_register_id');
    }
}
