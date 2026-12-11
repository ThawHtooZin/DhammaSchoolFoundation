<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Media\MagazineJournalResource;
use App\Models\MagazineIssue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MagazinesJournalsController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return MagazineJournalResource::collection(
            MagazineIssue::query()->where('is_published', true)
                ->whereNotNull('pdf_path')
                ->orderBy('sort_order')->orderByDesc('publication_date')
                ->paginate(min(50, max(1, (int) $request->query('per_page', 18))))
        );
    }
}
