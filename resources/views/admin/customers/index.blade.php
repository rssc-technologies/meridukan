@extends('admin.layouts.master')

@section('title', 'Customers')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <h5 class="mb-0">Customers</h5>
                <form method="GET" action="{{ route('admin.customers.index') }}" class="ms-lg-auto d-flex flex-column flex-lg-row gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, mobile, email, city">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected($status === \App\Models\User::STATUS_ACTIVE)>Active</option>
                        <option value="{{ \App\Models\User::STATUS_INACTIVE }}" @selected($status === \App\Models\User::STATUS_INACTIVE)>Inactive</option>
                    </select>
                    <button type="submit" class="btn btn-light border">Filter</button>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light border">Reset</a>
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
                            <th>City</th>
                            <th>Status</th>
                            <th>Total Orders</th>
                            <th>Created At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            @php($resolvedStatus = $customer->status ?: $customer->account_status)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->mobile ?: ($customer->mobile ?: 'N/A') }}</td>
                                <td>{{ $customer->email ?: 'N/A' }}</td>
                                <td>{{ $customer->city ?: 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($resolvedStatus ?: \App\Models\User::STATUS_INACTIVE) }}
                                    </span>
                                </td>
                                <td>{{ $customer->total_orders_count }}</td>
                                <td>{{ $customer->created_at?->format('d M Y h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.customers.status', $customer) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? \App\Models\User::STATUS_INACTIVE : \App\Models\User::STATUS_ACTIVE }}">
                                        <button type="submit" class="btn btn-sm {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'btn-secondary' : 'btn-success' }}">
                                            {{ $resolvedStatus === \App\Models\User::STATUS_ACTIVE ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-secondary py-4">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
@endsection
