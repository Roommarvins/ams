@extends('layouts.ams')

@section('title', 'Alumni Profile')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Edit Alumni Profile',
    'subtitle' => 'Keep your professional details up to date for the alumni directory.',
])

<div class="card portal-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('alumni.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="portal-profile-section">
                <h2 class="portal-profile-section__title">Profile photo</h2>
                <div class="portal-avatar-upload">
                    @if(auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="" id="avatar-preview" class="portal-avatar-preview ams-avatar-photo" width="72" height="72">
                    @else
                        <span id="avatar-preview" class="portal-avatar-preview portal-avatar-preview--initials" aria-hidden="true">{{ auth()->user()->initials() }}</span>
                    @endif
                    <div class="flex-grow-1" style="min-width: 200px;">
                        <input type="file" name="avatar" id="avatar-input" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, PNG, or WebP. Max 2 MB.</div>
                        @error('avatar')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="portal-profile-section">
                <h2 class="portal-profile-section__title">Academic background</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $profile->department) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Programme</label>
                        <input type="text" name="programme" class="form-control" value="{{ old('programme', $profile->programme) }}" placeholder="e.g. BSc Computer Science">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Graduation Year</label>
                        <input type="text" name="graduation_year" class="form-control" value="{{ old('graduation_year', $profile->graduation_year) }}" maxlength="4">
                    </div>
                </div>
            </div>

            <div class="portal-profile-section">
                <h2 class="portal-profile-section__title">Professional details</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Based in (city)</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $profile->location) }}" placeholder="Accra, Kumasi, Ho...">
                        <div class="form-text">Where you live or work now — not HTU campus (HTU is in Ho).</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company', $profile->company) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Job Title</label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $profile->job_title) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="4">{{ old('bio', $profile->bio) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mt-2">
                <button type="submit" class="btn portal-btn-primary">Save Profile</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var input = document.getElementById('avatar-input');
    var preview = document.getElementById('avatar-preview');
    if (!input || !preview) return;
    input.addEventListener('change', function (e) {
        var file = e.target.files && e.target.files[0];
        if (!file) return;
        var url = URL.createObjectURL(file);
        if (preview.tagName === 'IMG') {
            preview.src = url;
        } else {
            var img = document.createElement('img');
            img.id = 'avatar-preview';
            img.className = 'portal-avatar-preview ams-avatar-photo';
            img.width = 72;
            img.height = 72;
            img.alt = '';
            img.src = url;
            preview.replaceWith(img);
        }
    });
})();
</script>
@endpush
