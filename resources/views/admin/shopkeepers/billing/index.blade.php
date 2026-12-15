@extends('admin.layouts.master')

@section('title', 'Shopkeepers')

@section('content')
    <div class="card">
    <div class="card-header">
        <h5>Shopkeeper Billing</h5>
    </div>

    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Orders</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($shopkeepers as $shopkeeper)
                    <tr>
                        <td>{{ $shopkeeper->id }}</td>
                        <td>{{ $shopkeeper->name }}</td>
                        <td>{{ $shopkeeper->shopkeeper_orders_count }}</td>
                        <td>
                            <a href="{{ route('admin.billing.show', $shopkeeper) }}"
                               class="btn btn-primary btn-sm">
                                View Billing
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $shopkeepers->links() }}
    </div>
</div>
@endsection
