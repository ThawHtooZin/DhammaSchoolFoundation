<?php

namespace App\Http\Requests\Admin;

use App\Services\MagazinePdfStorage;
use App\Services\MediaUploadLimits;
use Illuminate\Foundation\Http\FormRequest;

class StoreMagazineIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $limits = app(MediaUploadLimits::class);

        return [
            'title_en' => ['required', 'string', 'max:255'],
            'summary_en' => ['nullable', 'string', 'max:2000'],
            'publication_date' => ['required', 'date'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_journal' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'pdf' => ['bail', 'nullable', 'file', 'mimes:pdf', 'max:'.intdiv(app(MagazinePdfStorage::class)->maxFileBytes(), 1024)],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.$limits->maxKilobytes(5 * 1024 * 1024)],
        ];
    }

    public function messages(): array
    {
        return [
            'pdf.max' => 'The PDF exceeds the maximum upload size of '.number_format(app(MagazinePdfStorage::class)->maxFileBytes() / 1024 / 1024, 1).' MB.',
            'pdf.mimes' => 'The publication file must be a PDF.',
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if ($this->boolean('is_published') && ! $this->hasFile('pdf')) {
                $validator->errors()->add('pdf', 'A PDF file is required before publishing this issue.');
            }
        }];
    }
}
