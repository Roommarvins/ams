@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
@include('partials.page-back', ['url' => route('admin.dashboard'), 'label' => 'Back to Dashboard'])

<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="h3 mb-1">Reports & Analytics</h1>
        <p class="mb-0 ams-page-subtitle">Platform-wide statistics and data exports.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.reports.export.alumni') }}" class="btn btn-secondary btn-sm">
            Export Alumni CSV
        </a>
        <a href="{{ route('admin.reports.export.donations') }}" class="btn btn-secondary btn-sm">
            Export Donations CSV
        </a>
    </div>
</div>

<div class="row g-3 mb-4 ">
    <div class="col-sm-6 col-lg">
        <div class="ams-stat-mini" style="border-color: rgba(106,103,206,0.35);">
            <div class="stat-label">Verified Graduates</div>
            <div class="stat-value">{{ number_format($stats['verified_graduates']) }}</div>
            <div class="small text-muted mt-1">Official graduation roster</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg">
        <div class="ams-stat-mini">
            <div class="stat-label">Registered Users</div>
            <div class="stat-value">{{ $stats['users_total'] }}</div>
            <div class="small text-muted mt-1">Platform accounts</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg">
        <div class="ams-stat-mini">
            <div class="stat-label">Approved Alumni</div>
            <div class="stat-value">{{ $stats['alumni_count'] }}</div>
            <div class="small text-muted mt-1">Signed up on platform</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg">
        <div class="ams-stat-mini">
            <div class="stat-label">Approved Students</div>
            <div class="stat-value">{{ $stats['student_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg">
        <div class="ams-stat-mini" style="border-color: rgba(245,158,11,0.3);">
            <div class="stat-label">Pending Approvals</div>
            <div class="stat-value text-warning">{{ $stats['pending_approvals'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4 ">
    <div class="col-md-6">
        <div class="ams-chart-card admin-card h-100">
            <div class="card-header">
                <h2 class="h5 mb-0">Users by Role</h2>
            </div>
            <div class="card-body p-4">
                @php $maxUsers = $stats['users_by_role']->max() ?: 1; @endphp
                @forelse($stats['users_by_role'] as $role => $count)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-capitalize fw-semibold">{{ $role }}</span>
                            <span>{{ $count }}</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-primary" style="width: {{ ($count / $maxUsers) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="ams-empty-state py-3">
                        No user data.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="ams-chart-card admin-card h-100">
            <div class="card-header">
                <h2 class="h5 mb-0">Mentorship Requests by Status</h2>
            </div>
            <div class="card-body p-4">
                @php
                    $statusColors = ['pending' => 'warning', 'accepted' => 'success', 'declined' => 'danger', 'completed' => 'info'];
                @endphp
                @forelse(['pending', 'accepted', 'declined', 'completed'] as $status)
                    @php $count = $mentorshipByStatus[$status] ?? 0; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-capitalize fw-semibold">{{ $status }}</span>
                            <span>{{ $count }}</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-{{ $statusColors[$status] }}" style="width: {{ $maxMentorship ? ($count / $maxMentorship) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="ams-empty-state py-3">
                        No mentorship data.
                    </div>
                @endforelse
                <div class="mt-3 small text-muted">Total requests: {{ $stats['mentorship_total'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 ">
    <div class="col-sm-6 col-md-4">
        <div class="ams-stat-mini">
            <div class="stat-label">Events</div>
            <div class="stat-value">{{ $stats['events_count'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="ams-stat-mini">
            <div class="stat-label">Total RSVPs</div>
            <div class="stat-value">{{ $stats['rsvps_total'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="ams-stat-mini">
            <div class="stat-label">Active Job Posts</div>
            <div class="stat-value">{{ $stats['jobs_active'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-6">
        <div class="ams-stat-mini">
            <div class="stat-label">Donations Total</div>
            <div class="stat-value">GHS {{ number_format($stats['donations_total'], 2) }}</div>
            <div class="small text-muted mt-1">{{ $stats['donations_count'] }} donation(s) recorded</div>
        </div>
    </div>
    <div class="col-sm-6 col-md-6">
        <div class="ams-stat-mini">
            <div class="stat-label">Mentorship Requests</div>
            <div class="stat-value">{{ $stats['mentorship_total'] }}</div>
            <a href="{{ route('admin.mentorship.index') }}" class="small mt-1 d-inline-block">Manage requests →</a>
        </div>
    </div>
</div>
@endsection
