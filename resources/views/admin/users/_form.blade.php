@php
    $editing = isset($user);
    $selectedRole = old('role', $editing ? $user->role : 'student');
    $profile = $editing ? $user->alumniProfile : null;
    $studentProfile = $editing ? $user->studentProfile : null;
@endphp

<div class="row g-3">
    <div class="col-12">
        @include('partials.portal.avatar-upload-field', ['user' => $editing ? $user : new \App\Models\User()])
    </div>
    <div class="col-md-6">
        <label for="name" class="form-label">Full name</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $editing ? $user->name : '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $editing ? $user->email : '') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="role" class="form-label">Role</label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="student" @selected($selectedRole === 'student')>Student</option>
            <option value="alumni" @selected($selectedRole === 'alumni')>Alumni</option>
            <option value="admin" @selected($selectedRole === 'admin')>Admin</option>
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="pending" @selected(old('status', $editing ? $user->status : 'pending') === 'pending')>Pending</option>
            <option value="approved" @selected(old('status', $editing ? $user->status : '') === 'approved')>Approved</option>
            <option value="rejected" @selected(old('status', $editing ? $user->status : '') === 'rejected')>Rejected</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6" id="htuIndexField">
        <label for="htu_index_number" class="form-label">HTU Index Number</label>
        <input type="text" name="htu_index_number" id="htu_index_number" class="form-control @error('htu_index_number') is-invalid @enderror" value="{{ old('htu_index_number', $editing ? $user->htu_index_number : '') }}">
        <div class="form-text">Required for alumni. Auto-derived from student email for students.</div>
        @error('htu_index_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" @unless($editing) required @endunless>
        @if($editing)
            <div class="form-text">Leave blank to keep the current password.</div>
        @endif
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" @unless($editing) required @endunless>
    </div>
</div>

<div id="alumniProfileFields" class="mt-4 pt-3 border-top">
    <h3 class="h6 text-uppercase text-muted mb-3">Alumni profile</h3>
    <div class="row g-3">
        <div class="col-md-6">
            <label for="company" class="form-label">Company</label>
            <input type="text" name="company" id="company" class="form-control" value="{{ old('company', $profile?->company) }}">
        </div>
        <div class="col-md-6">
            <label for="job_title" class="form-label">Job title</label>
            <input type="text" name="job_title" id="job_title" class="form-control" value="{{ old('job_title', $profile?->job_title) }}">
        </div>
        <div class="col-md-6">
            <label for="department" class="form-label">Department</label>
            <input type="text" name="department" id="department" class="form-control" value="{{ old('department', $profile?->department) }}">
        </div>
        <div class="col-md-6">
            <label for="industry" class="form-label">Industry</label>
            <input type="text" name="industry" id="industry" class="form-control" value="{{ old('industry', $profile?->industry) }}">
        </div>
        <div class="col-md-6">
            <label for="programme" class="form-label">Programme</label>
            <input type="text" name="programme" id="programme" class="form-control" value="{{ old('programme', $profile?->programme) }}">
        </div>
        <div class="col-md-6">
            <label for="graduation_year" class="form-label">Graduation year</label>
            <input type="text" name="graduation_year" id="graduation_year" class="form-control" value="{{ old('graduation_year', $profile?->graduation_year) }}">
        </div>
        <div class="col-12">
            <label for="bio" class="form-label">Bio</label>
            <textarea name="bio" id="bio" rows="4" class="form-control">{{ old('bio', $profile?->bio) }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="location" class="form-label">Location</label>
            <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $profile?->location) }}">
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $profile?->phone ?? $studentProfile?->phone) }}">
        </div>
    </div>
</div>

<div id="studentProfileFields" class="mt-4 pt-3 border-top">
    <h3 class="h6 text-uppercase text-muted mb-3">Student profile</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <label for="student_department" class="form-label">Department</label>
            <input type="text" name="student_department" id="student_department" class="form-control" value="{{ old('student_department', $studentProfile?->department) }}">
        </div>
        <div class="col-md-4">
            <label for="student_program" class="form-label">Program</label>
            <input type="text" name="student_program" id="student_program" class="form-control" value="{{ old('student_program', $studentProfile?->program) }}">
        </div>
        <div class="col-md-4">
            <label for="student_level" class="form-label">Level</label>
            <input type="text" name="student_level" id="student_level" class="form-control" value="{{ old('student_level', $studentProfile?->level) }}">
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var roleSelect = document.getElementById('role');
        var htuField = document.getElementById('htuIndexField');
        var alumniFields = document.getElementById('alumniProfileFields');
        var studentFields = document.getElementById('studentProfileFields');

        function syncRoleFields() {
            if (!roleSelect) return;
            var role = roleSelect.value;
            if (htuField) htuField.style.display = role === 'alumni' ? '' : 'none';
            if (alumniFields) alumniFields.style.display = role === 'alumni' ? '' : 'none';
            if (studentFields) studentFields.style.display = role === 'student' ? '' : 'none';
        }

        roleSelect?.addEventListener('change', syncRoleFields);
        syncRoleFields();
    });
</script>
@endpush
