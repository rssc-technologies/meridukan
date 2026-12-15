@extends('admin.layouts.master')

@section('title', 'Shopkeepers')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <h5 class="mb-0">Shopkeepers</h5>
                <form method="GET" action="{{ route('admin.shopkeepers.index') }}" class="ms-lg-auto d-flex flex-column flex-lg-row gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, mobile, email">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected($status === \App\Models\User::STATUS_ACTIVE)>Active</option>
                        <option value="{{ \App\Models\User::STATUS_INACTIVE }}" @selected($status === \App\Models\User::STATUS_INACTIVE)>Inactive</option>
                    </select>
                    <button type="submit" class="btn btn-light border">Filter</button>
                    <a href="{{ route('admin.shopkeepers.index') }}" class="btn btn-light border">Reset</a>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Total Orders</th>
                            <th>This Month</th>
                            <th>Free</th>
                            <th>Paid</th>
                            <th>Amount</th>
                            <th>Invoice</th>
                            <th>Created At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shopkeepers as $shopkeeper)
                            @php($resolvedStatus = $shopkeeper->status ?: $shopkeeper->account_status)
                            <tr>
                                <td>{{ $shopkeeper->id }}</td>
                                <td>{{ $shopkeeper->name }}</td>
                                <td>{{ $shopkeeper->mobile ?: ($shopkeeper->mobile ?: 'N/A') }}</td>
                                <td>{{ $shopkeeper->email ?: 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($resolvedStatus ?: \App\Models\User::STATUS_INACTIVE) }}
                                    </span>
                                </td>
                                <td> {{ $shopkeeper->total_orders_count }} </td>
                                <td>{{ $shopkeeper->current_month_orders }}  </td>
                                <td>{{ $shopkeeper->free_orders }} </td>
                                <td> {{ $shopkeeper->paid_orders }} </td>
                                <td> ₹{{ number_format($shopkeeper->billing_amount,2) }} </td>
                                <td> <span class="badge bg-secondary"> Not Generated </span> </td>
                                <td>{{ $shopkeeper->created_at?->format('d M Y h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.shopkeepers.show', $shopkeeper) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.shopkeepers.edit', $shopkeeper) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.shopkeepers.status', $shopkeeper) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? \App\Models\User::STATUS_INACTIVE : \App\Models\User::STATUS_ACTIVE }}">
                                        <button type="submit" class="btn btn-sm {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'btn-secondary' : 'btn-success' }}">
                                            {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.shopkeepers.destroy', $shopkeeper) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this shopkeeper?')">Delete</button>
                                    </form>
                                    <!--<form action="{{ route('admin.shopkeepers.generate.invoice',$shopkeeper) }}" method="POST"  class="d-inline">-->
                                    <!--    @csrf-->
                                    <!--    <button class="btn btn-primary btn-sm"> Generate Invoice  </button>-->
                                    <!--</form>-->
                                    @if($shopkeeper->invoice)

                                        <a href="{{ route('admin.shopkeepers.invoice', [$shopkeeper, $shopkeeper->invoice]) }}"
                                           class="btn btn-success btn-sm">
                                            View
                                        </a>
                                    
                                        
                                    
                                    @else
                                    
                                        <form method="POST"
                                              action="{{ route('admin.shopkeepers.generate.invoice', $shopkeeper) }}"
                                              class="d-inline">
                                    
                                            @csrf
                                    
                                            <button class="btn btn-primary btn-sm">
                                    
                                                Generate
                                    
                                            </button>
                                    
                                        </form>
                                    
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $shopkeepers->links() }}
            </div>
        </div>
    </div>
@endsection
