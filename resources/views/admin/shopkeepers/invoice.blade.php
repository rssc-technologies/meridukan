@extends('admin.layouts.master')

@section('title', 'Invoice')

@section('content')

<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Invoice {{ $invoice->invoice_number }}
        </h5>

        <a href="{{ route('admin.shopkeepers.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">
                <strong>Invoice No</strong>
                <p>{{ $invoice->invoice_number }}</p>
            </div>

            <div class="col-md-4">
                <strong>Shopkeeper</strong>
                <p>{{ $shopkeeper->shop_name }}</p>
            </div>

            <div class="col-md-4">
                <strong>Billing Month</strong>
                <p>
                    {{ date('F', mktime(0, 0, 0, $invoice->billing_month, 1)) }}
                    {{ $invoice->billing_year }}
                </p>
            </div>

            <div class="col-md-3">
                <strong>Total Orders</strong>
                <p>{{ $invoice->total_orders }}</p>
            </div>

            <div class="col-md-3">
                <strong>Free Orders</strong>
                <p>{{ $invoice->free_orders }}</p>
            </div>

            <div class="col-md-3">
                <strong>Paid Orders</strong>
                <p>{{ $invoice->chargeable_orders }}</p>
            </div>

            <div class="col-md-3">
                <strong>Price Per Order</strong>
                <p>₹{{ number_format($invoice->price_per_order, 2) }}</p>
            </div>

            <div class="col-md-3">
                <strong>Subtotal</strong>
                <p>₹{{ number_format($invoice->subtotal, 2) }}</p>
            </div>

            <div class="col-md-3">
                <strong>Grand Total</strong>
                <p class="fw-bold">
                    ₹{{ number_format($invoice->grand_total, 2) }}
                </p>
            </div>

            <div class="col-md-3">
                <strong>Payment Status</strong>
                <p>
                    @if($invoice->payment_status == 'paid')
                        <span class="badge bg-success">
                            Paid
                        </span>
                    @else
                        <span class="badge bg-warning">
                            Pending
                        </span>
                    @endif
                </p>
            </div>

            <div class="col-md-3">
                <strong>Invoice Status</strong>
                <p>
                    @if($invoice->invoice_status == 'final')
                        <span class="badge bg-primary">
                            Final
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Draft
                        </span>
                    @endif
                </p>
            </div>

        </div>

    </div>

</div>


<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Invoice Orders
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Billing Type</th>
                        <th>Amount</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($invoice->items as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->order_number }}</td>

                        <td>{{ $item->customer_name }}</td>

                        <td>{{ ucfirst($item->order_status) }}</td>

                        <td>

                            @if($item->billing_type == 'free')

                                <span class="badge bg-success">
                                    FREE
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    PAID
                                </span>

                            @endif

                        </td>

                        <td>
                            ₹{{ number_format($item->amount, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">
                            No invoice items found.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<div class="card">

    <div class="card-header">
        <h5 class="mb-0">
            Invoice History
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>
                        <th>Invoice No</th>
                        <th>Month</th>
                        <th>Orders</th>
                        <th>Paid Orders</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Invoice</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                @foreach($invoiceHistory as $history)

                    <tr>

                        <td>
                            {{ $history->invoice_number }}
                        </td>

                        <td>
                            {{ date('F', mktime(0,0,0,$history->billing_month,1)) }}
                            {{ $history->billing_year }}
                        </td>

                        <td>
                            {{ $history->total_orders }}
                        </td>

                        <td>
                            {{ $history->chargeable_orders }}
                        </td>

                        <td>
                            ₹{{ number_format($history->grand_total, 2) }}
                        </td>

                        <td>

                            @if($history->payment_status == 'paid')

                                <span class="badge bg-success">
                                    Paid
                                </span>

                            @else

                                <span class="badge bg-warning">
                                    Pending
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($history->invoice_status == 'final')

                                <span class="badge bg-primary">
                                    Final
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    Draft
                                </span>

                            @endif

                        </td>

                        <td class="d-flex gap-1">

                            <a href="{{ route('admin.viewMonthlyinvoice', $history) }}"  class="btn btn-sm btn-primary">View</a>

                            <a href="{{ route('admin.invoice.download', $history) }}"  class="btn btn-sm btn-success">  PDF</a>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $invoiceHistory->links() }}
        </div>

    </div>

</div>

@endsection