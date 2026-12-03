@extends('admin.layouts.app')

@section('title', 'Payment Methods')
@section('page-title', 'Payment Methods')

@section('content')
    <div class="page-heading">
        <div><h1>Payment Methods</h1><p>Manage payment instructions shown to customers.</p></div>
        @can('payment-methods.create')
            <a class="button button-primary" href="{{ route('admin.payment-methods.create') }}">Add payment method</a>
        @endcan
    </div>
    <section class="card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Account name</th><th>Account number</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($paymentMethods as $paymentMethod)
                        <tr>
                            <td><a href="{{ route('admin.payment-methods.show', $paymentMethod) }}">{{ $paymentMethod->name }}</a></td>
                            <td>{{ $paymentMethod->account_name }}</td>
                            <td>{{ $paymentMethod->account_number }}</td>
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
