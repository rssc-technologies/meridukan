@extends('admin.layouts.master')

@section('title', 'Monthly Invoice')

@section('content')

<div class="card radius-10 mb-4">

    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-0">
                Invoice #{{ $invoice->invoice_number }}
            </h5>

            <small class="text-muted">
                {{ date('F', mktime(0,0,0,$invoice->billing_month,1)) }}
                {{ $invoice->billing_year }}
            </small>
        </div>

        <div>

            <a href="{{ route('admin.invoice.download',$invoice) }}"
               class="btn btn-success">
                <i class="bx bx-download"></i>
                Download PDF
            </a>

            <a href="{{ url()->previous() }}"
               class="btn btn-secondary">
                Back
            </a>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-6">

        <div class="card radius-10">

            <div class="card-header">

                <h6 class="mb-0">

                    Shopkeeper Details

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>

                        <th width="40%">Shop Name</th>

                        <td>{{ $shopkeeper->shop_name }}</td>

                    </tr>

                    <tr>

                        <th>Owner</th>

                        <td>{{ $shopkeeper->owner_name }}</td>

                    </tr>

                    <tr>

                        <th>Mobile</th>

                        <td>{{ $shopkeeper->mobile }}</td>

                    </tr>

                    <tr>

                        <th>Email</th>

                        <td>{{ $shopkeeper->email }}</td>

                    </tr>

                    <tr>

                        <th>City</th>

                        <td>{{ $shopkeeper->city }}</td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card radius-10">

            <div class="card-header">

                <h6 class="mb-0">

                    Invoice Summary

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-borderless mb-0">

                    <tr>

                        <th width="45%">Invoice Number</th>

                        <td>{{ $invoice->invoice_number }}</td>

                    </tr>

                    <tr>

                        <th>Billing Month</th>

                        <td>

                            {{ date('F',mktime(0,0,0,$invoice->billing_month,1)) }}

                            {{ $invoice->billing_year }}

                        </td>

                    </tr>

                    <tr>

                        <th>Total Orders</th>

                        <td>{{ $invoice->total_orders }}</td>

                    </tr>

                    <tr>

                        <th>Free Orders</th>

                        <td>{{ $invoice->free_orders }}</td>

                    </tr>

                    <tr>

                        <th>Paid Orders</th>

                        <td>{{ $invoice->chargeable_orders }}</td>

                    </tr>

                    <tr>

                        <th>Price / Order</th>

                        <td>

                            ₹{{ number_format($invoice->price_per_order,2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>Subtotal</th>

                        <td>

                            ₹{{ number_format($invoice->subtotal,2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Grand Total

                        </th>

                        <td>

                            <strong class="text-success">

                                ₹{{ number_format($invoice->grand_total,2) }}

                            </strong>

                        </td>

                    </tr>

                    <tr>

                        <th>Payment Status</th>

                        <td>

                            @if($invoice->payment_status=='paid')

                                <span class="badge bg-success">

                                    Paid

                                </span>

                            @else

                                <span class="badge bg-warning text-dark">

                                    Pending

                                </span>

                            @endif

                        </td>

                    </tr>

                    <tr>

                        <th>Invoice Status</th>

                        <td>

                            @if($invoice->invoice_status=='final')

                                <span class="badge bg-primary">

                                    Final

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Draft

                                </span>

                            @endif

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="card radius-10 mt-4">

    <div class="card-header">

        <h5 class="mb-0">

            Invoice Order Details

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                <tr>

                    <th>#</th>

                    <th>Order Number</th>

                    <th>Customer</th>

                    <th>Mobile</th>

                    <th>Status</th>

                    <th>Billing Type</th>

                    <th class="text-end">

                        Amount

                    </th>

                </tr>

                </thead>

                <tbody>

                @forelse($invoice->items as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $item->order_number }}

                        </td>

                        <td>

                            {{ $item->customer_name }}

                        </td>

                        <td>

                            {{ $item->customer_mobile }}

                        </td>

                        <td>

                            {{ ucfirst($item->order_status) }}

                        </td>

                        <td>

                            @if($item->billing_type=='free')

                                <span class="badge bg-success">

                                    FREE

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    PAID

                                </span>

                            @endif

                        </td>

                        <td class="text-end">

                            ₹{{ number_format($item->amount,2) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center">

                            No Invoice Items Found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection