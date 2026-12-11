<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateGradeRequest extends StoreGradeRequest
{
    public function rules(): array
    {
        $grade = $this->route('grade');

        return [
            'name_en' => ['required', 'string', 'max:80', Rule::unique('grades', 'name_en')->ignore($grade?->id)],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
