@extends('admin.layouts.master')

@section('title', 'Customer Details')

@section('content')
    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Customer Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-light border">Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold">Name</label>
                    <p class="mb-0">{{ $customer->name }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Mobile</label>
                    <p class="mb-0">{{ $customer->mobile ?: ($customer->mobile ?: 'N/A') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Email</label>
                    <p class="mb-0">{{ $customer->email ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">City</label>
                    <p class="mb-0">{{ $customer->city ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ ucfirst($customer->status ?: $customer->account_status ?: \App\Models\User::STATUS_INACTIVE) }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Created At</label>
                    <p class="mb-0">{{ $customer->created_at?->format('d M Y h:i A') }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Address</label>
                    <p class="mb-0">{{ $customer->address ?: 'N/A' }}</p>
                </div>
                <div class="col-md-2">
                    <label class="fw-bold">Pincode</label>
                    <p class="mb-0">{{ $customer->pincode ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Total Parchi Requests</h6>
                    <h4 class="mb-0">{{ $customer->total_parchi_requests_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Total Orders</h6>
                    <h4 class="mb-0">{{ $customer->total_orders_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Delivered Orders</h6>
                    <h4 class="mb-0 text-success">{{ $customer->delivered_orders_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Cancelled Orders</h6>
                    <h4 class="mb-0 text-danger">{{ $customer->cancelled_orders_count }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Recent Orders</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order No</th>
                            <th>Shop</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>{{ $order->order_no ?: $order->order_number ?: ('#'.$order->id) }}</td>
                                <td>{{ $order->shop?->shop_name ?: 'N/A' }}</td>
                                <td>{{ number_format((float) $order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ \App\Models\Order::statusLabel((string) $order->status) }}</span>
                                </td>
                                <td>{{ $order->created_at?->format('d M Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Recent Parchi Requests</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Request No</th>
                            <th>Shop</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentParchiRequests as $request)
                            <tr>
                                <td>{{ $request->request_no }}</td>
                                <td>{{ $request->shop?->shop_name ?: 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst($request->status) }}</span></td>
                                <td>{{ $request->created_at?->format('d M Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-3">No parchi requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
