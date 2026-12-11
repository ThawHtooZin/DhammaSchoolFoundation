<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateSchoolClassRequest extends StoreSchoolClassRequest
{
    public function rules(): array
    {
        $schoolClass = $this->route('schoolClass');
        return [
            'name_en' => ['required', 'string', 'max:80', Rule::unique('school_classes', 'name_en')->ignore($schoolClass?->id)],
            'name_my' => ['required', 'string', 'max:80', Rule::unique('school_classes', 'name_my')->ignore($schoolClass?->id)],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
