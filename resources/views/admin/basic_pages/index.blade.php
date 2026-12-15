@extends('admin.layouts.master')

@section('title', 'Basic Pages')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                <h5 class="mb-0">Basic Pages</h5>
                <div class="ms-lg-auto d-flex gap-2">
                    <form method="GET" action="{{ route('admin.basic-pages.index') }}" class="d-flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search title or slug">
                        <button type="submit" class="btn btn-light border">Search</button>
                    </form>
                    <a href="{{ route('admin.basic-pages.create') }}" class="btn btn-primary">Add Page</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pages as $page)
                            <tr>
                                <td>{{ $pages->firstItem() + $loop->index }}</td>
                                <td>{{ $page->title }}</td>
                                <td>{{ $page->slug }}</td>
                                <td>
                                    <span class="badge {{ $page->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $page->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ optional($page->updated_at)->format('d M Y, h:i A') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.basic-pages.show', $page) }}" class="btn btn-sm btn-light border">View</a>
                                    <a href="{{ route('admin.basic-pages.edit', $page) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.basic-pages.destroy', $page) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this page?')">Delete</button>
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
                {{ $pages->links() }}
            </div>
        </div>
    </div>
@endsection
