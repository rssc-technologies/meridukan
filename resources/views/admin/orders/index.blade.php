@extends('admin.layouts.master')

@section('title', 'Orders')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column gap-2">
                <h5 class="mb-0">Orders</h5>
                <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search order no, customer, shop, mobile">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            @foreach ($allowedStatuses as $statusOption)
                                <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ \App\Models\Order::statusLabel($statusOption) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="payment_status" class="form-select">
                            <option value="">All Payment</option>
                            @foreach ($allowedPaymentStatuses as $paymentStatusOption)
                                <option value="{{ $paymentStatusOption }}" @selected($paymentStatus === $paymentStatusOption)>{{ ucwords(str_replace('_', ' ', $paymentStatusOption)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="shop_id" class="form-select">
                            <option value="">All Shops</option>
                            @foreach ($shops as $shop)
                                <option value="{{ $shop->id }}" @selected((string) $shopId === (string) $shop->id)>{{ $shop->shop_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="customer_id" class="form-select">
                            <option value="">All Customers</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected((string) $customerId === (string) $customer->id)>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="start_date" value="{{ $startDate }}" class="form-control" placeholder="From">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="end_date" value="{{ $endDate }}" class="form-control" placeholder="To">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-light border">Filter</button>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-light border">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th>Shop</th>
                            <th>Total Amount</th>
                            <th>Advance Amount</th>
                            <th>Remaining Amount</th>
                            <th>Payment Status</th>
                            <th>Order Status</th>
                            <th>Created At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $order->order_no ?: $order->order_number ?: ('#'.$order->id) }}</td>
                                <td>{{ $order->customer?->name ?: 'N/A' }}</td>
                                <td>{{ $order->shop?->shop_name ?: 'N/A' }}</td>
                                <td>{{ number_format((float) $order->total_amount, 2) }}</td>
                                <td>{{ number_format((float) $order->advance_amount, 2) }}</td>
                                <td>{{ number_format((float) $order->remaining_amount, 2) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucwords(str_replace('_', ' ', (string) $order->payment_status)) }}</span></td>
                                <td>
                                    @php($orderStatusClass = match ($order->status) {
                                        \App\Models\Order::STATUS_CONFIRMED => 'bg-info',
                                        \App\Models\Order::STATUS_DELIVERED => 'bg-success',
                                        \App\Models\Order::STATUS_CANCELLED => 'bg-danger',
                                        default => 'bg-secondary',
                                    })
                                    <span class="badge {{ $orderStatusClass }}">{{ \App\Models\Order::statusLabel((string) $order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at?->format('d M Y h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light border">View</a>

                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-secondary py-4">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
