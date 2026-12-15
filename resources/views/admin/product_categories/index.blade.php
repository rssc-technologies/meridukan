@extends('admin.layouts.master')

@section('title', 'Product Categories')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <h5 class="mb-0">Product Categories</h5>
                <div class="ms-lg-auto d-flex gap-2">
                    <form method="GET" action="{{ route('admin.product-categories.index') }}" class="d-flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search name or slug">
                        <button type="submit" class="btn btn-light border">Search</button>
                    </form>
                    <a href="{{ route('admin.product-categories.create') }}" class="btn btn-primary">Add Category</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->slug }}</td>
                                <td>
                                    @if ($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="rounded" width="45" height="45">
                                    @else
                                        <span class="text-secondary">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $category->status === \App\Models\ProductCategory::STATUS_ACTIVE ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.product-categories.show', $category) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.product-categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.product-categories.destroy', $category) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
