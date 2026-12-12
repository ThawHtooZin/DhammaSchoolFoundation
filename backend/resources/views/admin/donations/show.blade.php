@extends('admin.layouts.app')
@section('title', 'Donation review')
@section('page-title', 'Donation review')
@section('content')
    <div class="page-heading">
        <div><p><a href="{{ route('admin.donations.index') }}">← Donations</a></p><h1>Donation #{{ $donation->id }}</h1></div>
        <div class="actions">
            <span class="badge">{{ $donation->status->label() }}</span>
            @can('donations.delete')
                <form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" onsubmit="return confirm('Permanently delete this donation and its payment slip?');">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger" type="submit">Delete donation</button>
                </form>
            @endcan
        </div>
    </div>
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="donation-review-grid">
        <section class="card">
            <div class="card-header"><h2>Donor and transfer details</h2></div>
            <div class="card-body">
                <div class="form-grid">
                    <div><strong>Donor</strong><p>{{ $donation->donor_name }}</p></div>
                    <div><strong>Email</strong><p>{{ $donation->email }}</p></div>
                    <div><strong>Phone</strong><p>{{ $donation->phone ?: '—' }}</p></div>
                    <div><strong>Amount</strong><p>{{ number_format($donation->amount) }} MMK</p></div>
                    <div><strong>Submitted</strong><p>{{ $donation->created_at->format('Y-m-d H:i') }}</p></div>
                    <div><strong>Language</strong><p>{{ strtoupper($donation->language) }}</p></div>
                    <div class="form-field full"><strong>Payment account</strong><p>{{ $donation->paymentMethod?->bankDetails()['label'] }} · {{ $donation->paymentMethod?->account_name }} · {{ $donation->paymentMethod?->phone_number }}</p></div>
                    <div class="form-field full"><strong>Donor message</strong><p>{{ $donation->message ?: '—' }}</p></div>
                    @if ($donation->reviewed_at)<div class="form-field full"><strong>Reviewed by</strong><p>{{ $donation->reviewer?->name ?? 'Management account' }} · {{ $donation->reviewed_at->format('Y-m-d H:i') }}</p></div>@endif
                    @if ($donation->rejection_reason)<div class="form-field full"><strong>Rejection reason</strong><p>{{ $donation->rejection_reason }}</p></div>@endif
                    @if ($donation->certificate)<div class="form-field full"><strong>Certificate</strong><p>{{ $donation->certificate->certificate_number }}</p></div>@endif
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2>Verification decision</h2></div>
            <div class="card-body">
                <div class="form-field">
                    <label for="payment-slip-preview">Payment slip</label>
                    <a href="{{ route('admin.donations.slip', $donation) }}" target="_blank" rel="noopener" aria-label="Open full-size payment slip">
                        <img id="payment-slip-preview" class="donation-slip-preview" src="{{ route('admin.donations.slip', $donation) }}" alt="Payment slip submitted by {{ $donation->donor_name }}">
                    </a>
                </div>

                @if ($donation->status === \App\Enums\DonationStatus::Pending)
                    <div class="donation-decision-actions">
                        @can('donations.approve')
                            <form method="POST" action="{{ route('admin.donations.approve', $donation) }}">
                                @csrf
                                <button class="button button-primary" type="submit">Approve donation</button>
                            </form>
                        @endcan
                        @can('donations.reject')
                            <form id="donation-reject-form" method="POST" action="{{ route('admin.donations.reject', $donation) }}" class="donation-rejection-form">
                                @csrf
                                <div id="rejection-reason-field" class="form-field" @if (!old('rejection_reason')) hidden @endif>
                                    <label for="rejection_reason">Reason for rejection</label>
                                    <textarea class="form-control" id="rejection_reason" name="rejection_reason" minlength="3" maxlength="2000" @if (old('rejection_reason')) required @endif>{{ old('rejection_reason') }}</textarea>
                                </div>
                                <button id="reject-donation-button" class="button button-danger" type="button">{{ old('rejection_reason') ? 'Confirm rejection' : 'Reject donation' }}</button>
                            </form>
                        @endcan
                    </div>
                @else
                    <p class="text-muted">This donation has already been reviewed.</p>
                @endif
            </div>
        </section>
    </div>

    @if ($donation->status === \App\Enums\DonationStatus::Pending && auth('management')->user()?->can('donations.reject'))
        <script>
            (() => {
                const reasonField = document.getElementById('rejection-reason-field');
                const reasonInput = document.getElementById('rejection_reason');
                const rejectButton = document.getElementById('reject-donation-button');
                if (!reasonField || !reasonInput || !rejectButton) return;

                const hasPreviousReason = reasonInput.value.trim().length > 0;
                if (hasPreviousReason) {
                    reasonField.hidden = false;
                    reasonInput.required = true;
                    rejectButton.type = 'submit';
                    rejectButton.disabled = reasonInput.value.trim().length < 3;
                }

                rejectButton.addEventListener('click', (event) => {
                    if (rejectButton.type === 'submit') return;
                    event.preventDefault();
                    reasonField.hidden = false;
                    reasonInput.required = true;
                    rejectButton.type = 'submit';
                    rejectButton.textContent = 'Confirm rejection';
                    rejectButton.disabled = true;
                    reasonInput.focus();
                });

                reasonInput.addEventListener('input', () => {
                    rejectButton.disabled = reasonInput.value.trim().length < 3;
                });
            })();
        </script>
    @endif
@endsection
