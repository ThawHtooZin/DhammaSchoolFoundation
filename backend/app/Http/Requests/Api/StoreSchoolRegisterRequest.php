<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['idempotency_key' => $this->header('Idempotency-Key')]);
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        return [
            'idempotency_key' => ['required', 'uuid'],
            'academic_year' => ['required', 'string', 'in:2026-2027'],
            'application_date' => ['required', 'date_format:Y-m-d'],
            'school_name' => ['required', 'string', 'max:255'],
            'village' => ['nullable', 'string', 'max:255'],
            'township' => ['required', 'string', 'max:255'],
            'state_region' => ['required', 'string', 'max:255'],
            'established_year' => ['required', 'string', 'max:20'],
            'class_count' => ['required', 'integer', 'min:1', 'max:65535'],
            'student_count' => ['required', 'integer', 'min:0'],
            'school_address' => ['required', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:32'],
            'signatory_name' => ['required', 'string', 'max:255'],
            'signatory_role' => ['nullable', 'string', 'max:100'],
            'signature_image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
            'rows' => ['required', 'array', 'min:3', 'max:100'],
            'rows.*' => ['array'],
            'rows.*.class_name' => ['nullable', 'string', 'max:80'],
            'rows.*.male_student_count' => ['nullable', 'integer', 'min:0'],
            'rows.*.female_student_count' => ['nullable', 'integer', 'min:0'],
            'rows.*.total_student_count' => ['nullable', 'integer', 'min:0'],
            'rows.*.teacher_name' => ['nullable', 'string', 'max:255'],
            'rows.*.teacher_training_status' => ['nullable', 'string', 'max:100'],
            'rows.*.remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
