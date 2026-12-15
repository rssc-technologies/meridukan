@extends('admin.layouts.master')

@section('title', 'Add Basic Page')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Add Basic Page</h5>
            <a href="{{ route('admin.basic-pages.index') }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.basic-pages.store') }}" method="POST">
                @csrf
                @include('admin.basic_pages._form')
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Save Page</button>
                </div>
            </form>
        </div>
    </div>
@endsection
