<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $group->title ?? '') }}" required maxlength="255">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="max_students" class="form-label">Max students</label>
        <input type="number" name="max_students" id="max_students" class="form-control @error('max_students') is-invalid @enderror"
               value="{{ old('max_students', $group->max_students ?? '') }}" min="1" max="100">
        @error('max_students')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="field_of_interest" class="form-label">Field of interest</label>
        <input type="text" name="field_of_interest" id="field_of_interest" class="form-control @error('field_of_interest') is-invalid @enderror"
               value="{{ old('field_of_interest', $group->field_of_interest ?? '') }}" required maxlength="255">
        @error('field_of_interest')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $group->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="admin_notes" class="form-label">Admin notes</label>
        <textarea name="admin_notes" id="admin_notes" rows="2" class="form-control @error('admin_notes') is-invalid @enderror">{{ old('admin_notes', $group->admin_notes ?? '') }}</textarea>
        @error('admin_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @isset($group)
        <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                @foreach(['draft', 'pending_mentor', 'active', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $group->status) === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endisset
</div>
