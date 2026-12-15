@extends('admin.layouts.master')

@section('title', 'Edit Customer')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Customer</h5>
            <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $customer->mobile ?: $customer->mobile) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $customer->pincode) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        @php($selectedStatus = old('status', $customer->status ?: $customer->account_status ?: \App\Models\User::STATUS_ACTIVE))
                        <select name="status" class="form-select" required>
                            <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected($selectedStatus === \App\Models\User::STATUS_ACTIVE)>Active</option>
                            <option value="{{ \App\Models\User::STATUS_INACTIVE }}" @selected($selectedStatus === \App\Models\User::STATUS_INACTIVE)>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
@endsection
