@extends('admin.layouts.master')

@section('title', 'Order Details')

@section('content')
    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Order Details</h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="fw-bold">Order No</label>
                    <p class="mb-0">{{ $order->order_no ?: $order->order_number ?: ('#'.$order->id) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Order Status</label>
                    <p class="mb-0">{{ \App\Models\Order::statusLabel((string) $order->status) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Payment Status</label>
                    <p class="mb-0">{{ ucwords(str_replace('_', ' ', (string) $order->payment_status)) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Placed At</label>
                    <p class="mb-0">{{ ($order->placed_at ?: $order->created_at)?->format('d M Y h:i A') }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Subtotal</label>
                    <p class="mb-0">{{ number_format((float) $order->subtotal, 2) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Delivery Charge</label>
                    <p class="mb-0">{{ number_format((float) $order->delivery_charge, 2) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Advance Amount</label>
                    <p class="mb-0">{{ number_format((float) $order->advance_amount, 2) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Remaining Amount</label>
                    <p class="mb-0">{{ number_format((float) $order->remaining_amount, 2) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Total Amount</label>
                    <p class="mb-0">{{ number_format((float) $order->total_amount, 2) }}</p>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold">Payment Method</label>
                    <p class="mb-0">{{ strtoupper((string) $order->payment_method) ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Update Order Status</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="row g-2">
                @csrf
                @method('PATCH')
                <div class="col-md-3">
                    <select name="status" class="form-select" required>
                        @foreach ($allowedStatuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected((string) $order->status === (string) $statusOption)>{{ \App\Models\Order::statusLabel($statusOption) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" name="cancel_reason" class="form-control" value="{{ old('cancel_reason', $order->cancel_reason) }}" placeholder="Cancel reason (only for cancelled)">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card radius-10 h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Customer Details</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Name:</strong> {{ $order->customer?->name ?: 'N/A' }}</p>
                    <p class="mb-1"><strong>Mobile:</strong> {{ $order->customer?->mobile ?: ($order->customer?->mobile ?: 'N/A') }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->customer?->email ?: 'N/A' }}</p>
                    <p class="mb-0"><strong>City:</strong> {{ $order->customer?->city ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card radius-10 h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Shop Details</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Shop:</strong> {{ $order->shop?->shop_name ?: 'N/A' }}</p>
                    <p class="mb-1"><strong>Owner:</strong> {{ $order->shop?->owner_name ?: ($order->shop?->shopkeeper?->name ?? 'N/A') }}</p>
                    <p class="mb-1"><strong>Mobile:</strong> {{ $order->shop?->mobile ?: 'N/A' }}</p>
                    <p class="mb-1"><strong>Category:</strong> {{ $order->shop?->shopCategory?->name ?: 'N/A' }}</p>
                    <p class="mb-0"><strong>City:</strong> {{ $order->shop?->city ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Delivery Address</h6>
        </div>
        <div class="card-body">
            @if ($deliveryAddress)
                <p class="mb-1"><strong>Name:</strong> {{ $deliveryAddress->name ?: 'N/A' }}</p>
                <p class="mb-1"><strong>Mobile:</strong> {{ $deliveryAddress->mobile ?: ($deliveryAddress->mobile ?: 'N/A') }}</p>
                <p class="mb-1"><strong>Address:</strong> {{ trim(($deliveryAddress->address_line_1 ?: '').' '.($deliveryAddress->address_line_2 ?: '')) ?: 'N/A' }}</p>
                <p class="mb-1"><strong>Landmark:</strong> {{ $deliveryAddress->landmark ?: 'N/A' }}</p>
                <p class="mb-0"><strong>City/State/Pincode:</strong> {{ trim(($deliveryAddress->city ?: '').', '.($deliveryAddress->state ?: '').' '.($deliveryAddress->pincode ?: '')) }}</p>
            @else
                <p class="mb-0 text-secondary">No delivery address found.</p>
            @endif
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Order Items</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($order->orderItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->product_name ?: ($item->product?->name ?: ($item->product?->product_name ?: 'N/A')) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->unit ?: 'N/A' }}</td>
                                <td>{{ number_format((float) ($item->price ?? $item->product_price ?? $item->unit_price ?? 0), 2) }}</td>
                                <td>{{ number_format((float) ($item->total ?? $item->item_total ?? $item->total_price ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-3">No order items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card radius-10 mb-3">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Payment History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Paid At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($order->payments as $payment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ ucfirst((string) $payment->payment_type) }}</td>
                                <td>{{ number_format((float) $payment->amount, 2) }}</td>
                                <td>{{ strtoupper((string) $payment->payment_method) ?: 'N/A' }}</td>
                                <td>{{ $payment->transaction_id ?: 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst((string) $payment->status) }}</span></td>
                                <td>{{ $payment->paid_at?->format('d M Y h:i A') ?: 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-3">No payments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card radius-10 h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Related Parchi Request</h6>
                </div>
                <div class="card-body">
                    @if ($order->parchiRequest)
                        <p class="mb-1"><strong>Request No:</strong> {{ $order->parchiRequest->request_no }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst((string) $order->parchiRequest->status) }}</p>
                        <p class="mb-1"><strong>Input Type:</strong> {{ ucfirst((string) $order->parchiRequest->input_type) }}</p>
                        <p class="mb-0"><strong>Items:</strong> {{ $order->parchiRequest->items->count() }}</p>
                    @else
                        <p class="mb-0 text-secondary">No parchi request linked.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card radius-10 h-100">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Related Quotation</h6>
                </div>
                <div class="card-body">
                    @if ($order->quotation)
                        <p class="mb-1"><strong>Quotation No:</strong> {{ $order->quotation->quotation_no }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst((string) $order->quotation->status) }}</p>
                        <p class="mb-1"><strong>Total Amount:</strong> {{ number_format((float) $order->quotation->total_amount, 2) }}</p>
                        <p class="mb-0"><strong>Items:</strong> {{ $order->quotation->items->count() }}</p>
                    @else
                        <p class="mb-0 text-secondary">No quotation linked.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <h6 class="mb-0">Status Timeline</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pending</td>
                            <td>{{ ($order->placed_at ?: $order->created_at)?->format('d M Y h:i A') ?: 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Confirmed</td>
                            <td>{{ $order->confirmed_at?->format('d M Y h:i A') ?: 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Delivered</td>
                            <td>{{ $order->delivered_at?->format('d M Y h:i A') ?: 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td>Cancelled</td>
                            <td>{{ $order->cancelled_at?->format('d M Y h:i A') ?: 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
