@extends('admin.layouts.master')

@section('title', 'View Shop Category')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Shop Category Details</h5>
            <a href="{{ route('admin.shop-categories.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="fw-bold">Name</label>
                    <p class="mb-0">{{ $category->name }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Slug</label>
                    <p class="mb-0">{{ $category->slug }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ $category->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Image</label>
                    <div>
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded" width="80" height="80">
                        @else
                            <p class="mb-0 text-secondary">N/A</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
