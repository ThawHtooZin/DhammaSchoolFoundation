@extends('admin.layouts.app')

@section('title', 'Payment Methods')
@section('page-title', 'Payment Methods')

@section('content')
    <div class="page-heading">
        <div><h1>Payment Methods</h1><p>Manage bank and wallet accounts shown to donors.</p></div>
        @can('payment-methods.create')
            <a class="button button-primary" href="{{ route('admin.payment-methods.create') }}">Add payment method</a>
        @endcan
    </div>
    <section class="card">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="table-wrap">
            <table>
                <thead><tr><th>Provider</th><th>Account name</th><th>Phone number</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($paymentMethods as $paymentMethod)
                        <tr>
                            <td><div style="display:flex;align-items:center;gap:10px">
                                @if ($paymentMethod->logo_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($paymentMethod->logo_path) }}" alt="" style="width:36px;height:36px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px">@endif
                                <a href="{{ route('admin.payment-methods.show', $paymentMethod) }}">{{ $paymentMethod->provider_name }}</a>
                            </div></td>
                            <td>{{ $paymentMethod->account_name }}</td>
                            <td>{{ $paymentMethod->phone_number }}</td>
                            <td><span class="badge">{{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="actions">
                                <a class="button" href="{{ route('admin.payment-methods.show', $paymentMethod) }}">View</a>
                                @can('payment-methods.update')
                                    <a class="button" href="{{ route('admin.payment-methods.edit', $paymentMethod) }}">Edit</a>
                                @endcan
                                @can('payment-methods.activate')
                                    <form method="POST" action="{{ route('admin.payment-methods.activation', $paymentMethod) }}">
                                        @csrf
                                        <input type="hidden" name="is_active" value="{{ $paymentMethod->is_active ? '0' : '1' }}">
                                        <button class="button" type="submit">{{ $paymentMethod->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                @endcan
                                @can('payment-methods.delete')
                                    <form method="POST" action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}" onsubmit="return confirm('Delete this payment method? Existing payment and donation history will be kept.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">No payment methods configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $paymentMethods->links() }}</div>
    </section>
@endsection
