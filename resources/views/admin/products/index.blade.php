@extends('admin.layouts.master')

@section('title', 'Products')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <h5 class="mb-0">Products</h5>
                <div class="ms-lg-auto d-flex gap-2">
                    <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search product, slug, category, shopkeeper">
                        <button type="submit" class="btn btn-light border">Search</button>
                    </form>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add Product</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Shopkeeper</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($product->product_image_url)
                                        <img src="{{ $product->product_image_url }}" alt="{{ $product->product_name }}" class="rounded" width="45" height="45">
                                    @else
                                        <span class="text-secondary">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <p class="mb-0 fw-semibold">{{ $product->product_name }}</p>
                                    <small class="text-secondary">{{ $product->slug }}</small>
                                </td>
                                <td>{{ $product->category?->name ?: 'N/A' }}</td>
                                <td>{{ $product->shopkeeper?->shop_name ?: ($product->shopkeeper?->name ?: 'N/A') }}</td>
                                <td>{{ $product->product_price !== null ? number_format((float) $product->product_price, 2) : 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $product->status === \App\Models\Product::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                                    </form>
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
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
