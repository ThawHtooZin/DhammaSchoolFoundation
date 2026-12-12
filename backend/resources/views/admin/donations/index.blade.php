@extends('admin.layouts.app')
@section('title', 'Donations')
@section('page-title', 'Donations')
@section('content')
    <div class="page-heading">
        <div><h1>Donations</h1><p>Review KBZPay transfers and donor payment slips.</p></div>
    </div>
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <section class="card">
        <form method="GET" class="filter-row" action="{{ route('admin.donations.index') }}">
            <div class="form-field"><label for="status">Status</label><select class="form-control" id="status" name="status"><option value="">All statuses</option>@foreach (\App\Enums\DonationStatus::cases() as $status)<option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>@endforeach</select></div>
            <button class="button button-primary" type="submit">Filter</button>
        </form>
        <div class="table-wrap"><table><thead><tr><th>Donor</th><th>Amount</th><th>Submitted</th><th>Status</th><th></th></tr></thead><tbody>
            @forelse ($donations as $donation)
                <tr><td><strong>{{ $donation->donor_name }}</strong><br><span class="text-muted">{{ $donation->email }}</span></td><td>{{ number_format($donation->amount) }} MMK</td><td>{{ $donation->created_at->format('Y-m-d H:i') }}</td><td><span class="badge">{{ $donation->status->label() }}</span></td><td class="actions"><a class="button" href="{{ route('admin.donations.show', $donation) }}">Review</a>@can('donations.delete')<form method="POST" action="{{ route('admin.donations.destroy', $donation) }}" onsubmit="return confirm('Permanently delete this donation and its payment slip?');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Delete</button></form>@endcan</td></tr>
            @empty
                <tr><td colspan="5">No donations found.</td></tr>
            @endforelse
        </tbody></table></div>
        {{ $donations->links() }}
    </section>
@endsection
