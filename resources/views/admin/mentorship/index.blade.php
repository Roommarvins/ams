@extends('layouts.admin')

@section('title', 'Manage Mentorship')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Mentorship Requests</h1>
    <p class="mb-0 ams-page-subtitle">Assign alumni mentors and manage request statuses.</p>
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
                    <th class="text-end">Manage</th>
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
                        <td class="text-end">
                            <button type="button" class="btn btn-primary btn-sm"
                                    data-bs-toggle="modal" data-bs-target="#manageModal{{ $request->id }}">
                                Manage
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="manageModal{{ $request->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.mentorship.update', $request) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Manage Request — {{ $request->student->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label text-muted small">Student Message</label>
                                            <p class="mb-0">{{ $request->message }}</p>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="alumni_id_{{ $request->id }}" class="form-label">Assign Alumni Mentor</label>
                                                <select name="alumni_id" id="alumni_id_{{ $request->id }}" class="form-select">
                                                    <option value="">— Not assigned —</option>
                                                    @foreach($alumni as $alumnus)
                                                        <option value="{{ $alumnus->id }}" @selected($request->alumni_id == $alumnus->id)>{{ $alumnus->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="status_{{ $request->id }}" class="form-label">Status</label>
                                                <select name="status" id="status_{{ $request->id }}" class="form-select" required>
                                                    @foreach(['pending', 'accepted', 'declined', 'completed'] as $status)
                                                        <option value="{{ $status }}" @selected($request->status === $status)>{{ ucfirst($status) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label for="admin_notes_{{ $request->id }}" class="form-label">Admin Notes</label>
                                                <textarea name="admin_notes" id="admin_notes_{{ $request->id }}" rows="3" class="form-control">{{ $request->admin_notes }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6">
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
