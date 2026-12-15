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
                <img src="{{ asset($category->image_path) }}" alt="Category Image" class="rounded" width="60" height="60">
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        @php($selectedStatus = (string) old('is_active', isset($category) ? (int) $category->is_active : 1))
        <select name="is_active" class="form-select" required>
            <option value="1" @selected($selectedStatus === '1')>Active</option>
            <option value="0" @selected($selectedStatus === '0')>Inactive</option>
        </select>
    </div>
</div>
