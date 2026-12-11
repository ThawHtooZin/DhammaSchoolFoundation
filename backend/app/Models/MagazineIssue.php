<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title_en', 'title_my', 'summary_en', 'summary_my', 'publication_date', 'cover_path', 'pdf_path', 'pdf_size', 'sort_order', 'is_published'])]
class MagazineIssue extends Model
{
    protected function casts(): array
    {
        return ['publication_date' => 'date', 'pdf_size' => 'integer', 'sort_order' => 'integer', 'is_published' => 'boolean'];
    }
}
