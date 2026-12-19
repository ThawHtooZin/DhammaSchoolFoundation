@extends('admin.layouts.app')

@section('title', 'Order '.$order->order_number)
@section('page-title', 'Order details')

@section('content')
    <div class="page-heading">
        <div>
            <h1>{{ $order->order_number }}</h1>
            <p><span class="badge">{{ $order->status->label() }}</span></p>
        </div>
        <a class="button" href="{{ route('admin.orders.index') }}">Back to orders</a>
    </div>

    <div class="form-grid">
        <section class="card">
            <div class="card-header"><h2>Customer and delivery</h2></div>
            <div class="card-body">
                @if ($order->user)
                    <p><strong>{{ $order->user->name }}</strong> · {{ $order->user->email }}</p>
                @else
                    <p class="text-muted">Deleted account</p>
                @endif
                <p>{{ $order->delivery_name }} · {{ $order->phone }}</p>
                <p>{{ $order->address }}, {{ $order->township }}</p>
                <p>Created {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2>Order totals</h2></div>
            <div class="card-body">
                <p>Subtotal: <strong>{{ number_format($order->subtotal) }} MMK</strong></p>
                <p>Total: <strong>{{ number_format($order->total_amount) }} MMK</strong></p>
                @if ($order->rejection_reason)
                    <p>Latest rejection reason: {{ $order->rejection_reason }}</p>
                @endif
                @if ($order->delivered_at)
                    <p>Delivered {{ $order->delivered_at->format('Y-m-d H:i') }}</p>
                @endif
                @if (in_array($order->status, [\App\Enums\OrderStatus::PaymentApproved, \App\Enums\OrderStatus::Processing], true))
                    @can('orders.update-status')
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $order->status === \App\Enums\OrderStatus::PaymentApproved ? 'processing' : 'delivered' }}">
                            <button class="button button-primary" type="submit">
                                {{ $order->status === \App\Enums\OrderStatus::PaymentApproved ? 'Mark as processing' : 'Mark as delivered' }}
                            </button>
                        </form>
                    @endcan
                @endif
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2>Items</h2></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Item</th><th>Unit price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($order->orderItems as $line)
                            <tr>
                                <td>{{ $line->item_name }}@if ($line->option_values)<small class="block text-muted">{{ collect($line->option_values)->map(fn ($value, $key) => $key.': '.$value)->join(' · ') }}</small>@endif</td>
                                <td>{{ number_format($line->unit_price) }} MMK</td>
                                <td>{{ $line->quantity }}</td>
                                <td>{{ number_format($line->subtotal) }} MMK</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <div class="card-header"><h2>Payment attempts</h2></div>
            <div class="card-body">
                @forelse ($order->payments->sortBy('id') as $payment)
                    <article class="mb-[18px] border-b border-rule pb-[18px]">
                        <p>
                            <strong>{{ $payment->paymentMethod->provider_name }}</strong> · {{ number_format($payment->amount) }} MMK
                            · <span class="badge">{{ $payment->status->label() }}</span>
                        </p>
                        <p>{{ $payment->paymentMethod->bankDetails()['label'] }} · {{ $payment->paymentMethod->account_name }} · {{ $payment->paymentMethod->phone_number }}</p>
                        @if ($payment->reviewed_at)
                            <p class="text-muted">Reviewed {{ $payment->reviewed_at->format('Y-m-d H:i') }} by {{ $payment->reviewer?->name ?? 'Management account' }}</p>
                        @endif
                        @if ($payment->rejection_reason)
                            <p>Rejection reason: {{ $payment->rejection_reason }}</p>
                        @endif
                        @can('orders.view')
                            <a class="button" href="{{ route('admin.orders.payments.slip', [$order, $payment]) }}">View payment slip</a>
                        @endcan
                        @if ($payment->status === \App\Enums\PaymentStatus::Pending && $order->status === \App\Enums\OrderStatus::PaymentSubmitted)
                            @can('orders.approve-payment')
                                <form method="POST" action="{{ route('admin.orders.payments.approve', [$order, $payment]) }}" class="inline">
                                    @csrf
                                    <button class="button button-primary" type="submit">Approve payment</button>
                                </form>
                            @endcan
                            @can('orders.reject-payment')
                                <form method="POST" action="{{ route('admin.orders.payments.reject', [$order, $payment]) }}" class="mt-3">
                                    @csrf
                                    <label for="reason-{{ $payment->id }}">Reason for rejection</label>
                                    <textarea class="form-control" id="reason-{{ $payment->id }}" name="rejection_reason" required minlength="3" maxlength="2000"></textarea>
                                    <button class="button button-danger mt-2" type="submit">Reject payment</button>
                                </form>
                            @endcan
                        @endif
                    </article>
                @empty
                    <p class="text-muted">No payment has been submitted.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
