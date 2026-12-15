@extends('admin.layouts.master')

@section('title', 'View Basic Page')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Basic Page Details</h5>
            <a href="{{ route('admin.basic-pages.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="fw-bold">Title</label>
                    <p class="mb-0">{{ $page->title }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Slug</label>
                    <p class="mb-0">{{ $page->slug }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Meta Title</label>
                    <p class="mb-0">{{ $page->meta_title ?: 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold">Status</label>
                    <p class="mb-0">{{ $page->is_active ? 'Active' : 'Inactive' }}</p>
                </div>
                <div class="col-12">
                    <label class="fw-bold">Meta Description</label>
                    <p class="mb-0">{{ $page->meta_description ?: 'N/A' }}</p>
                </div>
            </div>

            <hr>

            <label class="fw-bold">Content</label>
            <div class="mt-2">
                {!! $page->content !!}
            </div>
        </div>
    </div>
@endsection
