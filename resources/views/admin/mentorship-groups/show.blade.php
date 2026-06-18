@extends('layouts.admin')

@section('title', $group->title)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.mentorship-groups.index') }}" class="text-decoration-none small">&larr; All groups</a>
        <h1 class="h3 mb-1 mt-2">{{ $group->title }}</h1>
        <p class="mb-0 ams-page-subtitle">{{ $group->field_of_interest }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.mentorship-groups.edit', $group) }}" class="btn btn-outline-secondary btn-sm">Edit details</a>
        @if($group->conversation)
            <a href="{{ route('conversations.show', $group->conversation) }}" class="btn btn-outline-primary btn-sm">Open group chat</a>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card admin-card mb-4">
            <div class="card-header bg-white"><h2 class="h5 mb-0">Overview</h2></div>
            <div class="card-body">
                <p class="mb-2"><strong>Status:</strong> <span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($group->status)) }}</span></p>
                <p class="mb-2"><strong>Mentor:</strong> {{ $group->mentor?->name ?? 'Not assigned' }}</p>
                <p class="mb-2"><strong>Students:</strong> {{ $group->members->count() }}@if($group->max_students) / {{ $group->max_students }} max @endif</p>
                @if($group->description)
                    <p class="mb-0"><strong>Description:</strong> {{ $group->description }}</p>
                @endif
            </div>
        </div>

        <div class="card admin-card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Students</h2>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Name</th><th>Department</th><th>Joined</th><th></th></tr></thead>
                    <tbody>
                        @forelse($group->members as $member)
                            <tr>
                                <td>{{ $member->user->name }}</td>
                                <td>{{ $member->user->studentProfile?->department ?? '—' }}</td>
                                <td>{{ $member->joined_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.mentorship-groups.students.destroy', [$group, $member->user]) }}" onsubmit="return confirm('Remove this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-3">No students assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card admin-card">
            <div class="card-header bg-white"><h2 class="h5 mb-0">Add students (admin-only enrollment)</h2></div>
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small">Filter by department</label>
                        <input type="text" name="department" class="form-control" value="{{ $departmentFilter }}" placeholder="e.g. Information Technology">
                    </div>
                    <div class="col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Filter list</button>
                        <a href="{{ route('admin.mentorship-groups.show', $group) }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                    </div>
                </form>

                @if($availableStudents->isEmpty())
                    <p class="text-muted mb-0">No available approved students match your filter.</p>
                @else
                    <form method="POST" action="{{ route('admin.mentorship-groups.students.store', $group) }}">
                        @csrf
                        <div class="mb-3" style="max-height: 240px; overflow-y: auto;">
                            @foreach($availableStudents as $student)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="student_ids[]" value="{{ $student->id }}" id="student_{{ $student->id }}">
                                    <label class="form-check-label" for="student_{{ $student->id }}">
                                        {{ $student->name }}
                                        @if($student->studentProfile?->department)
                                            <span class="text-muted small">({{ $student->studentProfile->department }})</span>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('student_ids')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                        <button type="submit" class="btn btn-primary btn-sm">Add selected students</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card admin-card mb-4">
            <div class="card-header bg-white"><h2 class="h5 mb-0">Assign mentor</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.mentorship-groups.assign-mentor', $group) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="alumni_id" class="form-label">Alumni mentor</label>
                        <select name="alumni_id" id="alumni_id" class="form-select @error('alumni_id') is-invalid @enderror" required>
                            <option value="">Select alumni...</option>
                            @foreach($alumni as $alumnus)
                                <option value="{{ $alumnus->id }}" @selected(old('alumni_id', $group->alumni_id) == $alumnus->id)>{{ $alumnus->name }}</option>
                            @endforeach
                        </select>
                        @error('alumni_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Assign & notify mentor</button>
                </form>
                <p class="small text-muted mt-2 mb-0">Assigning sets status to pending mentor until the alumni accepts.</p>
            </div>
        </div>

        @if($group->admin_notes)
            <div class="card admin-card">
                <div class="card-header bg-white"><h2 class="h6 mb-0">Admin notes</h2></div>
                <div class="card-body"><p class="mb-0 small">{{ $group->admin_notes }}</p></div>
            </div>
        @endif
    </div>
</div>
@endsection
