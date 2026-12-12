<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonationStatus;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Notifications\DonationStatusNotification;
use App\Services\DonationSlipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', Rule::enum(DonationStatus::class)]]);
        $donations = Donation::query()->with('paymentMethod')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.donations.index', compact('donations', 'filters'));
    }

    public function show(Donation $donation)
    {
        $donation->load(['paymentMethod', 'reviewer', 'certificate']);

        return view('admin.donations.show', compact('donation'));
    }

    public function destroy(Donation $donation, DonationSlipService $slips): RedirectResponse
    {
        $slipPath = $donation->slip_image;

        DB::transaction(function () use ($donation): void {
            $donation->user?->notifications()
                ->where('type', DonationStatusNotification::class)
                ->get()
                ->each(function ($notification) use ($donation): void {
                    if ((int) ($notification->data['donation_id'] ?? 0) === $donation->id) {
                        $notification->delete();
                    }
                });

            $donation->certificate()->delete();
            $donation->delete();
        });

        $slips->deleteStored($slipPath);

        return redirect()->route('admin.donations.index')->with('status', 'Donation and payment slip deleted.');
    }
}
