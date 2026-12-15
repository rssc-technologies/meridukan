@extends('admin.layouts.master')

@section('title', 'View Product')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Product Details</h5>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="fw-bold">Name</label>
                    <p class="mb-0">{{ $product->product_name }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Slug</label>
                    <p class="mb-0">{{ $product->slug ?: 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Category</label>
                    <p class="mb-0">{{ $product->category?->name ?: 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Shopkeeper</label>
                    <p class="mb-0">{{ $product->shopkeeper?->shop_name ?: ($product->shopkeeper?->name ?: 'N/A') }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Price</label>
                    <p class="mb-0">{{ $product->product_price !== null ? number_format((float) $product->product_price, 2) : 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Stock</label>
                    <p class="mb-0">{{ $product->product_stock }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ ucfirst($product->status) }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Image</label>
                    <div>
                        @if ($product->product_image_url)
                            <img src="{{ $product->product_image_url }}" alt="{{ $product->product_name }}" class="rounded" width="80" height="80">
                        @else
                            <p class="mb-0 text-secondary">N/A</p>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <label class="fw-bold">Description</label>
                    <p class="mb-0">{{ $product->description ?: 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
