@extends('layouts.admin')

@section('title', 'Mentorship Groups')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1">Mentorship Groups</h1>
        <p class="mb-0 ams-page-subtitle">Create cohorts, assign mentors, and manage group chat.</p>
    </div>
    <a href="{{ route('admin.mentorship-groups.create') }}" class="btn btn-primary">New Group</a>
</div>

<div class="card admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="status" class="form-label">Filter by Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['draft', 'pending_mentor', 'active', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($statusFilter === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.mentorship-groups.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Field</th>
                    <th>Mentor</th>
                    <th>Students</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                    <tr>
                        <td>{{ $group->title }}</td>
                        <td>{{ $group->field_of_interest }}</td>
                        <td>{{ $group->mentor?->name ?? '—' }}</td>
                        <td>{{ $group->members_count }}</td>
                        <td><span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($group->status)) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.mentorship-groups.show', $group) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No mentorship groups yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($groups->hasPages())
    <div class="mt-3 ams-pagination">{{ $groups->links() }}</div>
@endif
@endsection
