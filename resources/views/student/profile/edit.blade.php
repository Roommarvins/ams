@extends('layouts.ams')

@section('title', 'Student Profile')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Edit Student Profile',
    'subtitle' => 'Update your academic and contact information.',
])

<div class="card portal-card">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('partials.portal.avatar-upload-field')

            <div class="portal-profile-section">
                <h2 class="portal-profile-section__title">Academic information</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $profile->department) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Program</label>
                        <input type="text" name="program" class="form-control" value="{{ old('program', $profile->program) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Level</label>
                        <input type="text" name="level" class="form-control" value="{{ old('level', $profile->level) }}" placeholder="e.g. 100, 200, 300">
                    </div>
                </div>
            </div>

            <div class="portal-profile-section">
                <h2 class="portal-profile-section__title">Contact</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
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
