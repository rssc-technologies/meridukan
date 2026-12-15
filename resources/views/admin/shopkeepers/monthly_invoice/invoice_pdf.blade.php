<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1,
        h2,
        h3,
        h4,
        p {
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .header p {
            color: #777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .summary td.label {
            background: #f3f3f3;
            font-weight: bold;
            width: 25%;
        }

        .items {
            margin-top: 25px;
        }

        .items th {
            background: #efefef;
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        .items td {
            border: 1px solid #999;
            padding: 8px;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 11px;
            color: #666;
        }

        .grand-total {
            margin-top: 20px;
            width: 280px;
            float: right;
            border-collapse: collapse;
        }

        .grand-total td {
            border: 1px solid #999;
            padding: 8px;
        }

        .grand-total .title {
            background: #efefef;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="header">

        <h2>MERI DUKAN</h2>

        <p>Monthly Shopkeeper Invoice</p>

    </div>

    <table class="summary">

        <tr>

            <td class="label">Invoice Number</td>

            <td>{{ $invoice->invoice_number }}</td>

            <td class="label">Billing Month</td>

            <td>

                {{ date('F', mktime(0,0,0,$invoice->billing_month,1)) }}

                {{ $invoice->billing_year }}

            </td>

        </tr>

        <tr>

            <td class="label">Shop Name</td>

            <td>{{ $shopkeeper->shop_name }}</td>

            <td class="label">Owner Name</td>

            <td>{{ $shopkeeper->owner_name }}</td>

        </tr>

        <tr>

            <td class="label">Mobile</td>

            <td>{{ $shopkeeper->mobile }}</td>

            <td class="label">City</td>

            <td>{{ $shopkeeper->city }}</td>

        </tr>

        <tr>

            <td class="label">Payment Status</td>

            <td>

                {{ ucfirst($invoice->payment_status) }}

            </td>

            <td class="label">Invoice Status</td>

            <td>

                {{ ucfirst($invoice->invoice_status) }}

            </td>

        </tr>

    </table>

    <br>

    <h3>Invoice Summary</h3>

    <table class="summary">

        <tr>

            <td class="label">

                Total Orders

            </td>

            <td>

                {{ $invoice->total_orders }}

            </td>

            <td class="label">

                Free Orders

            </td>

            <td>

                {{ $invoice->free_orders }}

            </td>

        </tr>

        <tr>

            <td class="label">

                Paid Orders

            </td>

            <td>

                {{ $invoice->chargeable_orders }}

            </td>

            <td class="label">

                Price / Order

            </td>

            <td>

                ₹{{ number_format($invoice->price_per_order,2) }}

            </td>

        </tr>

        <tr>

            <td class="label">

                Subtotal

            </td>

            <td>

                ₹{{ number_format($invoice->subtotal,2) }}

            </td>

            <td class="label">

                Grand Total

            </td>

            <td>

                <strong>

                    ₹{{ number_format($invoice->grand_total,2) }}

                </strong>

            </td>

        </tr>

    </table>

    <table class="items">

        <thead>

            <tr>

                <th width="5%">#</th>

                <th width="20%">Order No</th>

                <th width="25%">Customer</th>

                <th width="15%">Mobile</th>

                <th width="12%">Status</th>

                <th width="10%">Billing</th>

                <th width="13%">Amount</th>

            </tr>

        </thead>

        <tbody>

            @foreach($invoice->items as $item)

                <tr>

                    <td class="center">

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

                    <td class="center">

                        {{ strtoupper($item->billing_type) }}

                    </td>

                    <td class="right">

                        ₹{{ number_format($item->amount,2) }}

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <table class="grand-total">

        <tr>

            <td class="title">

                Total Orders

            </td>

            <td class="right">

                {{ $invoice->total_orders }}

            </td>

        </tr>

        <tr>

            <td class="title">

                Paid Orders

            </td>

            <td class="right">

                {{ $invoice->chargeable_orders }}

            </td>

        </tr>

        <tr>

            <td class="title">

                Grand Total

            </td>

            <td class="right">

                <strong>

                    ₹{{ number_format($invoice->grand_total,2) }}

                </strong>

            </td>

        </tr>

    </table>

    <div style="clear: both;"></div>

    <div class="footer">

        Generated On :
        {{ $invoice->created_at->format('d M Y h:i A') }}

        <br><br>

        <strong>

            This is a computer generated invoice.

        </strong>

    </div>

</body>

</html>