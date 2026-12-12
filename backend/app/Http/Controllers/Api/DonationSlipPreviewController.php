<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationSlipService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationSlipPreviewController extends Controller
{
    public function __invoke(Donation $donation, DonationSlipService $slips): StreamedResponse
    {
        return $slips->response($donation);
    }
}
