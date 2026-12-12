@extends('admin.layouts.app')

@section('title', 'Edit '.$paymentMethod->provider_name)
@section('page-title', 'Edit payment method')

@section('content')
    <div class="page-heading"><div><h1>Edit payment method</h1><p>{{ $paymentMethod->provider_name }}</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.payment-methods.update', $paymentMethod) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.payment-methods.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Save changes</button>
                <a class="button" href="{{ route('admin.payment-methods.show', $paymentMethod) }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
