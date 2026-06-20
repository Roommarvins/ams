@extends('layouts.admin')

@section('title', 'All Users')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'All Users',
    'subtitle' => 'Browse, create, and manage registered accounts.',
])

<div class="d-flex justify-content-end gap-2 mb-3">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Create user</a>
    <a href="{{ route('admin.users.pending') }}" class="btn btn-secondary btn-sm">Pending approvals</a>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, HTU index...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">All roles</option>
                    <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                    <option value="alumni" @selected(($filters['role'] ?? '') === 'alumni')>Alumni</option>
                    <option value="student" @selected(($filters['role'] ?? '') === 'student')>Student</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                    <option value="approved" @selected(($filters['status'] ?? '') === 'approved')>Approved</option>
                    <option value="rejected" @selected(($filters['status'] ?? '') === 'rejected')>Rejected</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $user, 'size' => 'sm'])
                                <div>
                                    <div class="admin-user-cell__name">{{ $user->name }}</div>
                                    <div class="admin-user-cell__email">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>@include('partials.admin.role-badge', ['role' => $user->role])</td>
                        <td>@include('partials.admin.status-badge', ['status' => $user->status])</td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @can('delete', $user)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Delete {{ $user->name }}? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="ams-empty-state">
                                No users found.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer ams-pagination">{{ $users->links() }}</div>
    @endif
</div>
@endsection
