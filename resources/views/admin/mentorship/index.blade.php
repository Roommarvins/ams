@extends('layouts.admin')

@section('title', 'Manage Mentorship')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Mentorship Requests</h1>
    <p class="mb-0 ams-page-subtitle">View and manage direct student-to-alumni mentorship requests.</p>
</div>

<div class="card admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="status" class="form-label">Filter by Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['pending', 'accepted', 'declined', 'completed'] as $status)
                        <option value="{{ $status }}" @selected($statusFilter === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.mentorship.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card admin-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Field</th>
                    <th>Mentor</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Message</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td>{{ $request->student->name }}</td>
                        <td>{{ $request->field_of_interest }}</td>
                        <td>{{ $request->alumni?->name ?? '—' }}</td>
                        <td>
                            @php
                                $badge = match($request->status) {
                                    'pending' => 'warning',
                                    'accepted' => 'success',
                                    'declined' => 'danger',
                                    'completed' => 'info',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $badge }}">{{ ucfirst($request->status) }}</span>
                        </td>
                        <td>{{ $request->created_at->format('M d, Y') }}</td>
                        <td class="small text-muted">{{ Str::limit($request->message, 80) }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.mentorship.destroy', $request) }}" class="d-inline" onsubmit="return confirm('Delete this mentorship request? This will also remove any associated chat conversation.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="ams-empty-state">
                                No mentorship requests yet.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
        <div class="card-footer ams-pagination">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
