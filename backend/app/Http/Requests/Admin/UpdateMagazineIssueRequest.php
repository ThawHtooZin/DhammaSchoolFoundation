<?php

namespace App\Http\Requests\Admin;

use App\Models\MagazineIssue;

class UpdateMagazineIssueRequest extends StoreMagazineIssueRequest
{
    public function after(): array
    {
        return [function ($validator): void {
            $issue = $this->route('magazineIssue');
            if ($this->boolean('is_published') && ! $this->hasFile('pdf') && ! ($issue instanceof MagazineIssue && $issue->pdf_path)) {
                $validator->errors()->add('pdf', 'A PDF file is required before publishing this issue.');
            }
        }];
    }
}
