@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
@include('partials.admin.greeting', ['subtitle' => 'Here is what needs your attention today.'])

@php
    $attentionItems = array_filter([
        $stats['pending'] > 0 ? ['label' => 'Pending users', 'count' => $stats['pending'], 'route' => route('admin.users.pending')] : null,
        $stats['submission_pending'] > 0 ? ['label' => 'Pending submissions', 'count' => $stats['submission_pending'], 'route' => route('admin.announcement-submissions.index')] : null,
        $stats['groups_pending_mentor'] > 0 ? ['label' => 'Groups need mentor', 'count' => $stats['groups_pending_mentor'], 'route' => route('admin.mentorship-groups.index')] : null,
        $stats['mentorship_pending'] > 0 ? ['label' => 'Mentorship pending', 'count' => $stats['mentorship_pending'], 'route' => route('admin.mentorship.index')] : null,
    ]);
@endphp

@if(count($attentionItems) > 0)
    <div class="admin-attention-badges d-flex flex-wrap gap-2 mb-4">
        @foreach($attentionItems as $item)
            <a href="{{ $item['route'] }}" class="admin-attention-badge">
                {{ $item['label'] }}
                <span class="badge bg-warning text-dark ms-1">{{ $item['count'] }}</span>
            </a>
        @endforeach
    </div>
@endif

<div class="admin-kpi-strip row g-3 mb-4">
    @include('partials.admin-kpi', array_merge(
        [
            'label' => 'Registered Users',
            'value' => $stats['users'],
            'subtitle' => 'Platform accounts',
            'icon' => 'users',
            'href' => route('admin.users.index'),
        ],
        $kpiMetrics['users'] ?? []
    ))
    @include('partials.admin-kpi', [
        'label' => 'Verified Graduates',
        'value' => number_format($stats['verified_graduates']),
        'subtitle' => 'Official graduation roster',
        'icon' => 'graduation-cap',
        'href' => route('admin.verified-graduates.index'),
    ])
    @include('partials.admin-kpi', array_merge(
        [
            'label' => 'Pending Approvals',
            'value' => $stats['pending'],
            'highlight' => $stats['pending'] > 0,
            'icon' => 'clock',
            'href' => route('admin.users.pending'),
        ],
        $kpiMetrics['pending'] ?? []
    ))
    @include('partials.admin-kpi', array_merge(
        [
            'label' => 'Donations Total',
            'value' => 'GHS ' . number_format($stats['donations_total'], 2),
            'subtitle' => $stats['donations_count'] . ' recorded',
            'icon' => 'banknote',
            'href' => route('admin.donations.index'),
        ],
        $kpiMetrics['donations'] ?? []
    ))
    @include('partials.admin-kpi', array_merge(
        ['label' => 'Events', 'value' => $stats['events'], 'icon' => 'calendar', 'href' => route('admin.events.index')],
        $kpiMetrics['events'] ?? []
    ))
    @include('partials.admin-kpi', [
        'label' => 'Mentorship Pending',
        'value' => $stats['mentorship_pending'],
        'highlight' => $stats['mentorship_pending'] > 0,
        'icon' => 'handshake',
        'href' => route('admin.mentorship.index'),
    ])
</div>

<div class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'bar-chart-3', 'size' => 18, 'class' => 'me-1'])Overview</h2>
        <a href="{{ route('admin.reports.index') }}" class="small text-muted d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'arrow-right', 'size' => 14, 'class' => 'ms-1'])More analytics in Reports</a>
    </div>
    <div class="row g-4 mb-4">
        @include('partials.admin-chart', [
            'id' => 'chart-registrations-trend',
            'title' => 'New Registrations (Last 6 Months)',
            'icon' => 'user-plus',
            'hero' => true,
            'cols' => 'col-lg-6',
        ])
        @include('partials.admin-chart', [
            'id' => 'chart-donations-trend',
            'title' => 'Donations Trend (Last 6 Months)',
            'icon' => 'trending-up',
            'hero' => true,
            'cols' => 'col-lg-6',
        ])
    </div>
    <div class="row g-4">
        @include('partials.admin-chart', [
            'id' => 'chart-users-by-status',
            'title' => 'Users by Approval Status',
            'icon' => 'pie-chart',
            'cols' => 'col-lg-6',
        ])
        @include('partials.admin-chart', [
            'id' => 'chart-mentorship-requests',
            'title' => 'Mentorship Requests by Status',
            'icon' => 'handshake',
            'cols' => 'col-lg-6',
        ])
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="admin-card h-100 admin-action-queue">
            <div class="card-header d-flex align-items-center">
                @include('partials.lucide-icon', ['name' => 'list-checks', 'size' => 18, 'class' => 'me-1'])
                <h2 class="h5 mb-0">Action Queue</h2>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @php
                        $actionIcons = [
                            'Pending user approvals' => 'clock',
                            'Announcement submissions' => 'inbox',
                            'Groups pending mentor' => 'users-round',
                            'Pending mentorship requests' => 'handshake',
                        ];
                    @endphp
                    @foreach($actionItems as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ $item['route'] }}" class="text-decoration-none stretched-link d-flex align-items-center">
                                @include('partials.lucide-icon', ['name' => $actionIcons[$item['label']] ?? 'circle', 'size' => 16])
                                {{ $item['label'] }}
                            </a>
                            @if($item['count'] > 0)
                                <span class="badge bg-warning text-dark">{{ $item['count'] }}</span>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'link', 'size' => 18, 'class' => 'me-1'])Quick Links</h2>
                <a href="{{ route('admin.reports.index') }}" class="small d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'arrow-right', 'size' => 14, 'class' => 'ms-1'])View all analytics</a>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center">@include('partials.lucide-icon', ['name' => 'users', 'size' => 16])All Users</a>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center">@include('partials.lucide-icon', ['name' => 'calendar', 'size' => 16])Manage Events</a>
                    <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center">@include('partials.lucide-icon', ['name' => 'banknote', 'size' => 16])Donations</a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center">@include('partials.lucide-icon', ['name' => 'bar-chart-3', 'size' => 16])Reports &amp; Analytics</a>
                    <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-secondary text-start d-flex align-items-center">@include('partials.lucide-icon', ['name' => 'scroll-text', 'size' => 16])Audit Logs</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="admin-card glass-table-wrap">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h2 class="h5 mb-0 d-inline-flex align-items-center">@include('partials.lucide-icon', ['name' => 'clock', 'size' => 18, 'class' => 'me-1'])Pending Approvals</h2>
        <a href="{{ route('admin.users.pending') }}" class="btn btn-sm btn-outline-secondary">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPendingUsers as $user)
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            <div class="ams-empty-state">No pending users at this time.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/admin-dashboard-charts.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initAdminDashboardCharts(@json($charts));
            if (typeof initAdminKpiSparklines === 'function') {
                initAdminKpiSparklines();
            }
        });
    </script>
@endpush
