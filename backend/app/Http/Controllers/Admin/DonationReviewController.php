<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectDonationRequest;
use App\Models\Donation;
use App\Services\DonationReviewService;
use Illuminate\Http\RedirectResponse;

class DonationReviewController extends Controller
{
    public function approve(Donation $donation, DonationReviewService $reviews): RedirectResponse
    {
        $reviews->approve($donation, request()->user('management'));

        return back()->with('status', __('donations.approved'));
    }

    public function reject(RejectDonationRequest $request, Donation $donation, DonationReviewService $reviews): RedirectResponse
    {
        $reviews->reject($donation, $request->user('management'), $request->validated('rejection_reason'));

        return back()->with('status', __('donations.rejected'));
    }
}
