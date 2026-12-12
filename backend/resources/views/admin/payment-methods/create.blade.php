@extends('admin.layouts.app')

@section('title', 'Add Payment Method')
@section('page-title', 'Add payment method')

@section('content')
    <div class="page-heading"><div><h1>Add payment method</h1><p>Configure account details for customer payments.</p></div></div>
    <section class="card"><div class="card-body">
        <form method="POST" action="{{ route('admin.payment-methods.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.payment-methods.partials.form')
            <div class="actions mt-5">
                <button class="button button-primary" type="submit">Create payment method</button>
                <a class="button" href="{{ route('admin.payment-methods.index') }}">Cancel</a>
            </div>
        </form>
    </div></section>
@endsection
