<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolRegisterSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SchoolRegisterController extends Controller
{
    public function index(): View
    {
        return view('admin.school-registers.index', [
            'submissions' => SchoolRegisterSubmission::query()->latest('created_at')->paginate(25),
        ]);
    }

    public function show(SchoolRegisterSubmission $submission): View
    {
        $submission->load('rows');

        return view('admin.school-registers.show', compact('submission'));
    }

    public function signature(SchoolRegisterSubmission $submission): Response|StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($submission->signature_path), 404);

        return Storage::disk('local')->response($submission->signature_path, 'signature-image', [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
