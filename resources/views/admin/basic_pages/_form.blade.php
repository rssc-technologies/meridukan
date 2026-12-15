<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $page->title ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug ?? '') }}" placeholder="Auto-generated if empty">
    </div>

    <div class="col-12">
        <label class="form-label">Content <span class="text-danger">*</span></label>
        <textarea name="content" class="form-control" id="summernote" required>{{ old('content', $page->content ?? '') }}</textarea>
        <small class="text-secondary">HTML content is supported.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Meta Title</label>
        <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        @php($selectedStatus = (string) old('is_active', isset($page) ? (int) $page->is_active : 1))
        <select name="is_active" class="form-select" required>
            <option value="1" @selected($selectedStatus === '1')>Active</option>
            <option value="0" @selected($selectedStatus === '0')>Inactive</option>
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
    </div>
</div>