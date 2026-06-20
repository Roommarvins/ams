@php $item = $announcement ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $item?->title) }}" required>
</div>

<div class="mb-3">
    <label for="cover_image" class="form-label">Cover image</label>
    <input type="file" name="cover_image" id="cover_image" class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
    <div class="form-text">Optional banner shown on the announcements page (max 4 MB).</div>
    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($item?->coverImageUrl())
        <div class="mt-3">
            <label class="form-label d-block">Current cover</label>
            <img src="{{ $item->coverImageUrl() }}" alt="" class="portal-announcement-cover-preview">
        </div>
    @endif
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
