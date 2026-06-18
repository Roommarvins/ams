@php $item = $announcement ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $item?->title) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Body <span class="text-danger">*</span></label>
    <textarea name="body" class="form-control" rows="6" required>{{ old('body', $item?->body) }}</textarea>
</div>

<div class="form-check">
    <input type="checkbox" name="publish" value="1" class="form-check-input" id="publish"
        @checked(old('publish', $item?->isPublished() ?? false))>
    <label class="form-check-label" for="publish">Publish immediately</label>
</div>
