@extends('admin.layouts.master')

@section('title', 'Shopkeeper Details')

@section('content')
    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Shopkeeper Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.shopkeepers.edit', $shopkeeper) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.shopkeepers.index') }}" class="btn btn-light border">Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold">Name</label>
                    <p class="mb-0">{{ $shopkeeper->name }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Mobile</label>
                    <p class="mb-0">{{ $shopkeeper->mobile ?: ($shopkeeper->mobile ?: 'N/A') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Email</label>
                    <p class="mb-0">{{ $shopkeeper->email ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Shop Name</label>
                    <p class="mb-0">{{ $shopkeeper->shop_name ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Owner Name</label>
                    <p class="mb-0">{{ $shopkeeper->owner_name ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ ucfirst($shopkeeper->status ?: $shopkeeper->account_status ?: \App\Models\User::STATUS_INACTIVE) }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">City</label>
                    <p class="mb-0">{{ $shopkeeper->city ?: 'N/A' }}</p>
                </div>
                <!--<div class="col-md-4">-->
                <!--    <label class="fw-bold">Pincode</label>-->
                <!--    <p class="mb-0">{{ $shopkeeper->pincode ?: 'N/A' }}</p>-->
                <!--</div>-->
                <div class="col-md-4">
                    <label class="fw-bold">Total Orders</label>
                    <p class="mb-0">{{ $shopkeeper->total_orders_count }}</p>
                </div>
                <!--<div class="col-4">-->
                <!--    <label class="fw-bold">Total complated orders</label>-->
                <!--    <p class="mb-0">0</p>-->
                <!--</div>-->
                <!--<div class="col-12">-->
                <!--    <label class="fw-bold">Address</label>-->
                <!--    <p class="mb-0">{{ $shopkeeper->address ?: 'N/A' }}</p>-->
                <!--</div>-->
                <div class="col-12">
                    <label class="fw-bold">Business Address</label>
                    <p class="mb-0">{{ $shopkeeper->business_address ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

<div class="card radius-10">
    <div class="card-header bg-transparent">
        <h6 class="mb-0">Related Orders</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Payment Status</th>
                        <th>Status</th>
                        <th>Placed At</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $loop->index }}</td>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->customer?->name ?? 'N/A' }}</td>
                            <td>{{ $order->total_amount }}</td>
                            <td>{{ ucfirst($order->payment_status) }}</td>
                            <td>{{ ucfirst($order->status) }}</td>
                            <td>{{ $order->created_at?->format('d M Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">
                                No orders found.
                            </td>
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
