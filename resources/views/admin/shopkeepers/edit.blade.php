@extends('admin.layouts.master')

@section('title', 'Edit Shopkeeper')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Shopkeeper</h5>
            <a href="{{ route('admin.shopkeepers.show', $shopkeeper) }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.shopkeepers.update', $shopkeeper) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $shopkeeper->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $shopkeeper->mobile ?: $shopkeeper->mobile) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $shopkeeper->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shop Name</label>
                        <input type="text" name="shop_name" class="form-control" value="{{ old('shop_name', $shopkeeper->shop_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $shopkeeper->owner_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shop Category</label>
                        <select name="shop_category_id" class="form-select">
                            <option value="">Select category</option>
                            @foreach ($shopCategories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('shop_category_id', $shopkeeper->shop_category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $shopkeeper->city) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $shopkeeper->pincode) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        @php($selectedStatus = old('status', $shopkeeper->status ?: $shopkeeper->account_status ?: \App\Models\User::STATUS_ACTIVE))
                        <select name="status" class="form-select" required>
                            <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected($selectedStatus === \App\Models\User::STATUS_ACTIVE)>Active</option>
                            <option value="{{ \App\Models\User::STATUS_INACTIVE }}" @selected($selectedStatus === \App\Models\User::STATUS_INACTIVE)>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', $shopkeeper->address) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Business Address</label>
                        <textarea name="business_address" class="form-control" rows="2">{{ old('business_address', $shopkeeper->business_address) }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Update Shopkeeper</button>
                </div>
            </form>
        </div>
    </div>
@endsection
