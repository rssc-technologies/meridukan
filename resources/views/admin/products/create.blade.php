@extends('admin.layouts.master')

@section('title', 'Add Product')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Add Product</h5>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.products._form')
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection
