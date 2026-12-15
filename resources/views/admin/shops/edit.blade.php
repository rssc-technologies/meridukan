@extends('admin.layouts.master')

@section('title', 'Edit Shop')

@section('content')
    <div class="card radius-10">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Shop</h5>
            <a href="{{ route('admin.shops.show', $shop) }}" class="btn btn-light border">Back</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.shops.update', $shop) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Shopkeeper <span class="text-danger">*</span></label>
                        <select name="shopkeeper_id" class="form-select" required>
                            <option value="">Select shopkeeper</option>
                            @foreach ($shopkeepers as $shopkeeper)
                                <option value="{{ $shopkeeper->id }}" @selected((string) old('shopkeeper_id', $shop->shopkeeper_id) === (string) $shopkeeper->id)>
                                    {{ $shopkeeper->name }}{{ $shopkeeper->mobile ? ' ('.$shopkeeper->mobile.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shop Category</label>
                        <select name="shop_category_id" class="form-select">
                            <option value="">Select category</option>
                            @foreach ($shopCategories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('shop_category_id', $shop->shop_category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shop Name <span class="text-danger">*</span></label>
                        <input type="text" name="shop_name" class="form-control" value="{{ old('shop_name', $shop->shop_name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $shop->owner_name) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $shop->mobile) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $shop->email) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $shop->city) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $shop->pincode) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="{{ \App\Models\Shop::STATUS_ACTIVE }}" @selected(old('status', $shop->status) === \App\Models\Shop::STATUS_ACTIVE)>Active</option>
                            <option value="{{ \App\Models\Shop::STATUS_INACTIVE }}" @selected(old('status', $shop->status) === \App\Models\Shop::STATUS_INACTIVE)>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Verification Status <span class="text-danger">*</span></label>
                        <select name="verification_status" class="form-select" required>
                            <option value="{{ \App\Models\Shop::VERIFICATION_PENDING }}" @selected(old('verification_status', $shop->verification_status) === \App\Models\Shop::VERIFICATION_PENDING)>Pending</option>
                            <option value="{{ \App\Models\Shop::VERIFICATION_APPROVED }}" @selected(old('verification_status', $shop->verification_status) === \App\Models\Shop::VERIFICATION_APPROVED)>Approved</option>
                            <option value="{{ \App\Models\Shop::VERIFICATION_REJECTED }}" @selected(old('verification_status', $shop->verification_status) === \App\Models\Shop::VERIFICATION_REJECTED)>Rejected</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Opening Time</label>
                        <input type="time" name="opening_time" class="form-control" value="{{ old('opening_time', $shop->opening_time) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Closing Time</label>
                        <input type="time" name="closing_time" class="form-control" value="{{ old('closing_time', $shop->closing_time) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $shop->latitude) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $shop->longitude) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Address <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control" rows="3" required>{{ old('address', $shop->address) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Shop Image</label>
                        <input type="file" name="shop_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        @if ($shop->shop_image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$shop->shop_image) }}" alt="{{ $shop->shop_name }}" class="rounded" width="80" height="80">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Update Shop</button>
                </div>
            </form>
        </div>
    </div>
@endsection
