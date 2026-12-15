@extends('admin.layouts.master')

@section('title', 'Shop Details')

@section('content')
    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Shop Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.shops.edit', $shop) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.shops.index') }}" class="btn btn-light border">Back</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="fw-bold">Shop Name</label>
                    <p class="mb-0">{{ $shop->shop_name }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Owner Name</label>
                    <p class="mb-0">{{ $shop->owner_name ?: ($shop->shopkeeper?->name ?: 'N/A') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Shopkeeper</label>
                    <p class="mb-0">{{ $shop->shopkeeper?->name ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Mobile</label>
                    <p class="mb-0">{{ $shop->mobile ?: ($shop->shopkeeper?->mobile ?: ($shop->shopkeeper?->mobile ?: 'N/A')) }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Email</label>
                    <p class="mb-0">{{ $shop->email ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Category</label>
                    <p class="mb-0">{{ $shop->shopCategory?->name ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ ucfirst($shop->status) }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Verification</label>
                    <p class="mb-0">{{ ucfirst($shop->verification_status) }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Created At</label>
                    <p class="mb-0">{{ $shop->created_at?->format('d M Y h:i A') }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">City</label>
                    <p class="mb-0">{{ $shop->city ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Pincode</label>
                    <p class="mb-0">{{ $shop->pincode ?: 'N/A' }}</p>
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Coordinates</label>
                    <p class="mb-0">{{ $shop->latitude && $shop->longitude ? $shop->latitude.', '.$shop->longitude : 'N/A' }}</p>
                </div>
                <div class="col-12">
                    <label class="fw-bold">Address</label>
                    <p class="mb-0">{{ $shop->address ?: 'N/A' }}</p>
                </div>
                @if ($shop->shop_image)
                    <div class="col-md-4">
                        <label class="fw-bold">Shop Image</label>
                        <div>
                            <img src="{{ asset('storage/'.$shop->shop_image) }}" alt="{{ $shop->shop_name }}" class="rounded" width="90" height="90">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Products</h6>
                    <h4 class="mb-0">{{ $shop->products_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Orders</h6>
                    <h4 class="mb-0">{{ $shop->orders_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Parchi Requests</h6>
                    <h4 class="mb-0">{{ $shop->parchi_requests_count }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card radius-10 mb-0">
                <div class="card-body">
                    <h6 class="mb-1">Quotations</h6>
                    <h4 class="mb-0">{{ $shop->quotations_count }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Status Controls</h6>
        </div>
        <div class="card-body d-flex flex-wrap gap-2">
            <form action="{{ route('admin.shops.status', $shop) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? \App\Models\Shop::STATUS_INACTIVE : \App\Models\Shop::STATUS_ACTIVE }}">
                <button type="submit" class="btn {{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? 'btn-secondary' : 'btn-success' }}">
                    {{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? 'Deactivate Shop' : 'Activate Shop' }}
                </button>
            </form>

            <form action="{{ route('admin.shops.verification', $shop) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="verification_status" value="{{ \App\Models\Shop::VERIFICATION_APPROVED }}">
                <button type="submit" class="btn btn-success" @disabled($shop->verification_status === \App\Models\Shop::VERIFICATION_APPROVED)>Approve</button>
            </form>

            <form action="{{ route('admin.shops.verification', $shop) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="verification_status" value="{{ \App\Models\Shop::VERIFICATION_REJECTED }}">
                <button type="submit" class="btn btn-danger" @disabled($shop->verification_status === \App\Models\Shop::VERIFICATION_REJECTED)>Reject</button>
            </form>

            <form action="{{ route('admin.shops.verification', $shop) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <input type="hidden" name="verification_status" value="{{ \App\Models\Shop::VERIFICATION_PENDING }}">
                <button type="submit" class="btn btn-light border" @disabled($shop->verification_status === \App\Models\Shop::VERIFICATION_PENDING)>Mark Pending</button>
            </form>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Latest Products</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestProducts as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name ?: $product->product_name }}</td>
                                <td>{{ number_format((float) ($product->price ?? $product->product_price ?? 0), 2) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst((string) $product->status) }}</span></td>
                                <td>{{ $product->created_at?->format('d M Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-3">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Latest Orders</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment Status</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td>{{ $order->order_no ?: $order->order_number ?: ('#'.$order->id) }}</td>
                                <td>{{ $order->customer?->name ?: 'N/A' }}</td>
                                <td>{{ number_format((float) $order->total_amount, 2) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst((string) $order->payment_status) }}</span></td>
                                <td><span class="badge bg-light text-dark border">{{ \App\Models\Order::statusLabel((string) $order->status) }}</span></td>
                                <td>{{ $order->created_at?->format('d M Y h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-3">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
