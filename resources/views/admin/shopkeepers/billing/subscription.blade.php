@extends('admin.layouts.master')

@section('title','Billing Subscription')

@section('content')

<div class="container-fluid">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card">

        <div class="card-header d-flex justify-content-between">

            <h5>

                Billing Subscription

            </h5>

            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#subscriptionModal">

                Add Subscription

            </button>

        </div>

        <div class="card-body">

            @if($billing)

            <table class="table table-bordered">

                <tr>

                    <th>

                        Free Orders

                    </th>

                    <td>

                        {{ $billing->free_orders_per_month }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Price Per Order

                    </th>

                    <td>

                        ₹{{ $billing->price_per_extra_order }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Effective From

                    </th>

                    <td>

                        {{ $billing->effective_from }}

                    </td>

                </tr>

            </table>

            @else

            <div class="alert alert-warning">

                No subscription found.

            </div>

            @endif

        </div>

    </div>

</div>

@include('admin.shopkeepers.billing.subscription_modal')

@endsection