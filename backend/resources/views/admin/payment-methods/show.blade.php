@extends('admin.layouts.app')

@section('title', $paymentMethod->name)
@section('page-title', 'Payment method details')

@section('content')
    <div class="page-heading">
        <div><h1>{{ $paymentMethod->name }}</h1><p><span class="badge">{{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}</span></p></div>
        <div class="actions">
            <a class="button" href="{{ route('admin.payment-methods.index') }}">Back to payment methods</a>
            @can('payment-methods.update')
                <a class="button button-primary" href="{{ route('admin.payment-methods.edit', $paymentMethod) }}">Edit details</a>
            @endcan
        </div>
    </div>
    <section class="card"><div class="card-body">
        <p>Account name: {{ $paymentMethod->account_name }}</p>
        <p>Account number: {{ $paymentMethod->account_number }}</p>
        <p>Instructions: {{ $paymentMethod->instructions }}</p>
        @can('payment-methods.activate')
            <form method="POST" action="{{ route('admin.payment-methods.activation', $paymentMethod) }}">
                @csrf
                <input type="hidden" name="is_active" value="{{ $paymentMethod->is_active ? '0' : '1' }}">
                <button class="button" type="submit">{{ $paymentMethod->is_active ? 'Deactivate method' : 'Activate method' }}</button>
            </form>
        @endcan
    </div></section>
@endsection
