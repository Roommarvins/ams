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

            @include('partials.portal.avatar-upload-field')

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
