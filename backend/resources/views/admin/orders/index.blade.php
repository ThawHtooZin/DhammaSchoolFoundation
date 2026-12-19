@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Orders</h1>
            <p>Review customer orders and payment progress.</p>
        </div>
    </div>

    <section class="card">
        @can('orders.filter')
            <form class="filter-row" method="GET" action="{{ route('admin.orders.index') }}">
                <div class="form-field">
                    <label for="order-search">Order or user</label>
                    <input class="form-control" id="order-search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="255">
                </div>
                <div class="form-field">
                    <label for="order-status">Status</label>
                    <select class="form-control" id="order-status" name="status">
                        <option value="">All statuses</option>
                        @foreach (\App\Enums\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="button button-primary" type="submit">Apply filters</button>
            </form>
        @endcan

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Order status</th>
                        <th>Created</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>
                                @if ($order->user)
                                    {{ $order->user->name }}<br><span class="text-muted">{{ $order->user->email }}</span>
                                @else
                                    {{ $order->delivery_name }}<br><span class="text-muted">Deleted account</span>
                                @endif
                            </td>
                            <td>{{ number_format($order->total_amount) }} MMK</td>
                            <td>{{ $order->payments->last()?->status?->label() ?? 'Not submitted' }}</td>
                            <td><span class="badge">{{ $order->status->label() }}</span></td>
                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            <td><a class="button" href="{{ route('admin.orders.show', $order) }}">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">No orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $orders->links() }}</div>
    </section>
@endsection
