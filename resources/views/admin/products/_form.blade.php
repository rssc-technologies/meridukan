<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Product Category <span class="text-danger">*</span></label>
        <select name="product_category_id" class="form-select" required>
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('product_category_id', $product->product_category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Shopkeeper <span class="text-danger">*</span></label>
        <select name="shopkeeper_id" class="form-select" required>
            <option value="">Select shopkeeper</option>
            @foreach ($shopkeepers as $shopkeeper)
                <option value="{{ $shopkeeper->id }}" @selected((string) old('shopkeeper_id', $product->shopkeeper_id ?? '') === (string) $shopkeeper->id)>
                    {{ $shopkeeper->shop_name ?: $shopkeeper->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Product Name <span class="text-danger">*</span></label>
        <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug ?? '') }}" placeholder="Auto-generated if empty">
    </div>

    <div class="col-md-6">
        <label class="form-label">Product Image @if(empty($product))<span class="text-danger">*</span>@endif</label>
        <input type="file" name="product_image" class="form-control" accept=".jpg,.jpeg,.png,.webp" @if(empty($product)) required @endif>
        @if (!empty($product?->product_image_url))
            <div class="mt-2">
                <img src="{{ $product->product_image_url }}" alt="Product Image" class="rounded" width="60" height="60">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" name="product_price" class="form-control" value="{{ old('product_price', $product->product_price ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Stock <span class="text-danger">*</span></label>
        <input type="number" min="0" name="product_stock" class="form-control" value="{{ old('product_stock', $product->product_stock ?? 0) }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        @php($selectedStatus = old('status', $product->status ?? \App\Models\Product::STATUS_ACTIVE))
        <select name="status" class="form-select" required>
            <option value="{{ \App\Models\Product::STATUS_ACTIVE }}" @selected($selectedStatus === \App\Models\Product::STATUS_ACTIVE)>Active</option>
            <option value="{{ \App\Models\Product::STATUS_INACTIVE }}" @selected($selectedStatus === \App\Models\Product::STATUS_INACTIVE)>Inactive</option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="5" placeholder="Add product description (HTML/text)">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
