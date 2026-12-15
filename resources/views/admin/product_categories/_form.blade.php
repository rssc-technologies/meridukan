<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug ?? '') }}" placeholder="Auto-generated if empty">
    </div>

    <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @if (!empty($category?->image_url))
            <div class="mt-2">
                <img src="{{ $category->image_url }}" alt="Category Image" class="rounded" width="60" height="60">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            @php($selectedStatus = old('status', $category->status ?? \App\Models\ProductCategory::STATUS_ACTIVE))
            <option value="{{ \App\Models\ProductCategory::STATUS_ACTIVE }}" @selected($selectedStatus === \App\Models\ProductCategory::STATUS_ACTIVE)>Active</option>
            <option value="{{ \App\Models\ProductCategory::STATUS_INACTIVE }}" @selected($selectedStatus === \App\Models\ProductCategory::STATUS_INACTIVE)>Inactive</option>
        </select>
    </div>
</div>
