@extends('admin.layouts.master')

@section('title', 'Shopkeepers')

@section('content')
   <div class="card mb-3">
    <div class="card-header">
        <h5>{{ $shopkeeper->name }} - Billing Details</h5>
    </div>

    <div class="card-body">
        <div class="row">

            <div class="col-md-3">
                <h6>Total Orders</h6>
                <p>{{ $totalOrders }}</p>
            </div>

            <div class="col-md-3">
                <h6>Free Limit</h6>
                <p>{{ $billing->free_orders }}</p>
            </div>

            <div class="col-md-3">
                <h6>Charged Orders</h6>
                <p>{{ $chargedOrders }}</p>
            </div>

            <div class="col-md-3">
                <h6>Total Amount</h6>
                <p>₹ {{ $amount }}</p>
            </div>

        </div>
    </div>
</div>

{{-- SETTINGS FORM --}}
<div class="card">
    <div class="card-header">
        <h5>Billing Settings</h5>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.billing.update', $shopkeeper) }}">
            @csrf

            <div class="mb-3">
                <label>Free Orders</label>
                <input type="number" name="free_orders"
                       value="{{ $billing->free_orders }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Price Per Order</label>
                <input type="number" name="price_per_order"
                       value="{{ $billing->price_per_order }}"
                       class="form-control">
            </div>

            <button class="btn btn-success">Update</button>
        </form>
    </div>
</div>
@endsection
