<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\DonationSlipService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationSlipController extends Controller
{
    public function show(Donation $donation, DonationSlipService $slips): StreamedResponse
    {
        return $slips->response($donation);
    }
}
