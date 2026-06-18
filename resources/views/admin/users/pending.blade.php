@extends('layouts.admin')

@section('title', 'Pending Users')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Pending User Approvals',
    'subtitle' => 'Review and approve or reject new registration requests.',
])
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
        All Users
    </a>
</div>

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, HTU index...">
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.users.pending') }}" class="btn btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    @if($users->isEmpty())
        <div class="ams-empty-state">
            @if(! empty($filters['search']))
                No pending users match your search.
            @else
                No pending users at this time.
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>HTU Index</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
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
                            <td>
                                @if($user->htu_index_number)
                                    <code>{{ $user->htu_index_number }}</code>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.reject', $user) }}" class="d-inline" onsubmit="return confirm('Reject this user?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer ams-pagination">{{ $users->links() }}</div>
    @endif
</div>
@endsection
