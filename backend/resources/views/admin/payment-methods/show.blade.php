@extends('admin.layouts.app')

@section('title', $paymentMethod->provider_name)
@section('page-title', 'Payment method details')

@section('content')
    <div class="page-heading">
        <div><h1>{{ $paymentMethod->provider_name }}</h1><p><span class="badge">{{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}</span></p></div>
        <div class="actions">
            <a class="button" href="{{ route('admin.payment-methods.index') }}">Back to payment methods</a>
            @can('payment-methods.update')
                <a class="button button-primary" href="{{ route('admin.payment-methods.edit', $paymentMethod) }}">Edit details</a>
            @endcan
        </div>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <section class="card"><div class="card-body">
        @if ($paymentMethod->logo_path)<p><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($paymentMethod->logo_path) }}" alt="{{ $paymentMethod->provider_name }} logo" style="width:56px;height:56px;object-fit:contain"></p>@endif
        <p>Account name: {{ $paymentMethod->account_name }}</p>
        <p>Phone number: {{ $paymentMethod->phone_number }}</p>
        @can('payment-methods.activate')
            <form method="POST" action="{{ route('admin.payment-methods.activation', $paymentMethod) }}">
                @csrf
                <input type="hidden" name="is_active" value="{{ $paymentMethod->is_active ? '0' : '1' }}">
                <button class="button" type="submit">{{ $paymentMethod->is_active ? 'Deactivate method' : 'Activate method' }}</button>
            </form>
        @endcan
        @can('payment-methods.delete')
            <form class="mt-3" method="POST" action="{{ route('admin.payment-methods.destroy', $paymentMethod) }}" onsubmit="return confirm('Delete this payment method? Existing payment and donation history will be kept.');">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Delete payment method</button>
            </form>
        @endcan
    </div></section>
@endsection
