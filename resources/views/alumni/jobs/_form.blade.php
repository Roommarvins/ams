@php $item = $job ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $item?->title) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Type <span class="text-danger">*</span></label>
        <select name="type" class="form-select" required>
            <option value="job" @selected(old('type', $item?->type) === 'job')>Job</option>
            <option value="internship" @selected(old('type', $item?->type) === 'internship')>Internship</option>
            <option value="volunteer" @selected(old('type', $item?->type) === 'volunteer')>Volunteer</option>
            <option value="nss" @selected(old('type', $item?->type) === 'nss')>NSS</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Company <span class="text-danger">*</span></label>
        <input type="text" name="company" class="form-control" value="{{ old('company', $item?->company) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $item?->location) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Description <span class="text-danger">*</span></label>
        <textarea name="description" class="form-control" rows="5" required>{{ old('description', $item?->description) }}</textarea>
    </div>
    <div class="col-12">
        <label for="flyer" class="form-label">Opportunity photo / flyer</label>
        <input type="file" name="flyer" id="flyer" class="form-control @error('flyer') is-invalid @enderror" accept="image/*">
        <div class="form-text">Optional — shown on the jobs board and opportunity detail page. Max 4 MB.</div>
        @error('flyer')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if($item?->flyerUrl())
            <div class="mt-3">
                <label class="form-label d-block">Current flyer</label>
                <img src="{{ $item->flyerUrl() }}" alt="" class="portal-opportunity-card__flyer-preview">
            </div>
        @endif
    </div>
    <div class="col-12">
        <label class="form-label">Requirements</label>
        <textarea name="requirements" class="form-control" rows="4" placeholder="Qualifications, skills, experience...">{{ old('requirements', $item?->requirements) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Application Email</label>
        <input type="email" name="application_email" class="form-control" value="{{ old('application_email', $item?->application_email) }}" placeholder="careers@company.com">
    </div>
    <div class="col-md-6">
        <label class="form-label">Application URL</label>
        <input type="url" name="application_url" class="form-control" value="{{ old('application_url', $item?->application_url) }}" placeholder="https://...">
    </div>
    <div class="col-12">
        <label class="form-label">Application Instructions</label>
        <textarea name="application_instructions" class="form-control" rows="3" placeholder="How to apply, documents needed, subject line...">{{ old('application_instructions', $item?->application_instructions) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Name</label>
        <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $item?->contact_name) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Phone</label>
        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $item?->contact_phone) }}">
        <div class="form-text">Optional — shown on the job page for reference. Students apply via the application URL or email only.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Deadline</label>
        <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $item?->deadline?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Target department</label>
        <input type="text" name="target_department" class="form-control" value="{{ old('target_department', $item?->target_department) }}" placeholder="e.g. Information Technology">
        <div class="form-text">Optional — helps students in this department see your post first.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label">Target program</label>
        <input type="text" name="target_program" class="form-control" value="{{ old('target_program', $item?->target_program) }}" placeholder="e.g. BSc Information Technology">
        <div class="form-text">Optional — match students in a specific program.</div>
    </div>
    @if($item)
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" @selected(old('status', $item->status) === 'active')>Active</option>
                <option value="closed" @selected(old('status', $item->status) === 'closed')>Closed</option>
            </select>
        </div>
    @endif
</div>
