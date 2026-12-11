<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title_en', 'summary_en', 'publication_date', 'cover_path', 'pdf_path', 'pdf_size', 'sort_order', 'is_journal', 'is_published'])]
class MagazineIssue extends Model
{
    protected function casts(): array
    {
        return ['publication_date' => 'date', 'pdf_size' => 'integer', 'sort_order' => 'integer', 'is_journal' => 'boolean', 'is_published' => 'boolean'];
    }
}
