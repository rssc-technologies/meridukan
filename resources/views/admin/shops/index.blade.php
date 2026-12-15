@extends('admin.layouts.master')

@section('title', 'Shops')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column gap-2">
                <h5 class="mb-0">Shops</h5>
                <form method="GET" action="{{ route('admin.shops.index') }}" class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search shop, owner, mobile, city">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="{{ \App\Models\Shop::STATUS_ACTIVE }}" @selected($status === \App\Models\Shop::STATUS_ACTIVE)>Active</option>
                            <option value="{{ \App\Models\Shop::STATUS_INACTIVE }}" @selected($status === \App\Models\Shop::STATUS_INACTIVE)>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="verification_status" class="form-select">
                            <option value="">All Verification</option>
                            <option value="{{ \App\Models\Shop::VERIFICATION_PENDING }}" @selected($verificationStatus === \App\Models\Shop::VERIFICATION_PENDING)>Pending</option>
                            <option value="{{ \App\Models\Shop::VERIFICATION_APPROVED }}" @selected($verificationStatus === \App\Models\Shop::VERIFICATION_APPROVED)>Approved</option>
                            <option value="{{ \App\Models\Shop::VERIFICATION_REJECTED }}" @selected($verificationStatus === \App\Models\Shop::VERIFICATION_REJECTED)>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="shop_category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach ($shopCategories as $category)
                                <option value="{{ $category->id }}" @selected((string) $shopCategoryId === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-light border">Filter</button>
                        <a href="{{ route('admin.shops.index') }}" class="btn btn-light border">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Shop Name</th>
                            <th>Owner/Shopkeeper</th>
                            <th>Mobile</th>
                            <th>City</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Verification Status</th>
                            <th>Products</th>
                            <th>Orders</th>
                            <th>Created At</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shops as $shop)
                            <tr>
                                <td>{{ $shop->id }}</td>
                                <td>{{ $shop->shop_name }}</td>
                                <td>{{ $shop->shopkeeper?->name ?: 'N/A' }}</td>
                                <td>{{ $shop->mobile ?: ($shop->shopkeeper?->mobile ?: ($shop->shopkeeper?->mobile ?: 'N/A')) }}</td>
                                <td>{{ $shop->city ?: 'N/A' }}</td>
                                <td>{{ $shop->shopCategory?->name ?: 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($shop->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ ucfirst($shop->verification_status) }}</span>
                                </td>
                                <td>{{ $shop->products_count }}</td>
                                <td>{{ $shop->orders_count }}</td>
                                <td>{{ $shop->created_at?->format('d M Y h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.shops.edit', $shop) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.shops.status', $shop) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? \App\Models\Shop::STATUS_INACTIVE : \App\Models\Shop::STATUS_ACTIVE }}">
                                        <button type="submit" class="btn btn-sm {{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? 'btn-secondary' : 'btn-success' }}">
                                            {{ $shop->status === \App\Models\Shop::STATUS_ACTIVE ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.shops.destroy', $shop) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this shop?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-secondary py-4">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $shops->links() }}
            </div>
        </div>
    </div>
@endsection
