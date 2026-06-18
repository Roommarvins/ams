@extends('layouts.admin')

@section('title', 'Alumni Directory')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Alumni Directory',
    'subtitle' => 'Search and filter approved alumni profiles. Based in shows each alumnus\'s current city, not HTU campus (Ho).',
])

<div class="admin-card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, company...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select name="department" class="form-select">
                    <option value="">All departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" @selected(($filters['department'] ?? '') === $dept)>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Graduation Year</label>
                <select name="graduation_year" class="form-select">
                    <option value="">All years</option>
                    @foreach($graduationYears as $year)
                        <option value="{{ $year }}" @selected(($filters['graduation_year'] ?? '') === $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Alumni</th>
                    <th>Department</th>
                    <th>Year</th>
                    <th>Company</th>
                    <th>Job Title</th>
                    <th>Based in (city)</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profiles as $profile)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $profile->user, 'size' => 'sm'])
                                <div>
                                    <div class="admin-user-cell__name">{{ $profile->user->name }}</div>
                                    <div class="admin-user-cell__email">{{ $profile->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $profile->department ?? '—' }}</td>
                        <td>{{ $profile->graduation_year ?? '—' }}</td>
                        <td>{{ $profile->company ?? '—' }}</td>
                        <td>{{ $profile->job_title ?? '—' }}</td>
                        <td>{{ $profile->location ?? '—' }}</td>
                        <td>{{ $profile->phone ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="ams-empty-state">
                                No alumni profiles found.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($profiles->hasPages())
        <div class="card-footer ams-pagination">{{ $profiles->links() }}</div>
    @endif
</div>
@endsection
