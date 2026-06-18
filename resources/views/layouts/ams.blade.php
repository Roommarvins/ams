<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard')</title>
    @include('partials.htu-favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
@php
    $isPortalUser = auth()->check()
        && auth()->user()->isApproved()
        && (auth()->user()->isAlumni() || auth()->user()->isStudent());

    $portalDashboardActive = $isPortalUser && request()->routeIs('alumni.dashboard', 'student.dashboard');
    $portalDiscoverActive = $isPortalUser && request()->routeIs('announcements.*', 'events.*', 'jobs.*', 'alumni.jobs.*', 'portal.search');
    $portalMentorshipActive = $isPortalUser && request()->routeIs(
        'alumni.mentorship.*', 'student.mentorship.*',
        'alumni.mentorship-groups.*', 'student.mentorship-groups.*',
        'conversations.*'
    );
    $portalNetworkActive = $isPortalUser && request()->routeIs('alumni.network.*');
    $portalDonateActive = $isPortalUser && request()->routeIs('alumni.donations.*');
@endphp
<body class="ams-body{{ $isPortalUser ? ' ams-portal' : '' }}">
    @if($isPortalUser)
        @include('partials.portal.topbar', [
            'portalDashboardActive' => $portalDashboardActive,
            'portalDiscoverActive' => $portalDiscoverActive,
            'portalMentorshipActive' => $portalMentorshipActive,
            'portalNetworkActive' => $portalNetworkActive,
            'portalDonateActive' => $portalDonateActive,
        ])
    @else
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom ams-nav mb-4">
        <div class="container">
            @include('partials.htu-brand', ['class' => 'navbar-brand'])
            <button class="navbar-toggler ams-nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(auth()->user()->isApproved())
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('admin.dashboard') }}">@include('partials.lucide-icon', ['name' => 'layout-dashboard', 'size' => 17])Dashboard</a></li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">@include('partials.lucide-icon', ['name' => 'users', 'size' => 17])Users</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.users.pending') }}">@include('partials.lucide-icon', ['name' => 'clock', 'size' => 16])Pending Users</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.users.index') }}">@include('partials.lucide-icon', ['name' => 'users', 'size' => 16])All Users</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.alumni.index') }}">@include('partials.lucide-icon', ['name' => 'graduation-cap', 'size' => 16])Alumni Directory</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">@include('partials.lucide-icon', ['name' => 'folder-open', 'size' => 17])Content</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.announcements.index') }}">@include('partials.lucide-icon', ['name' => 'megaphone', 'size' => 16])Announcements</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.announcement-submissions.index') }}">@include('partials.lucide-icon', ['name' => 'inbox', 'size' => 16])Submission Queue</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.events.index') }}">@include('partials.lucide-icon', ['name' => 'calendar', 'size' => 16])Events</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.jobs.index') }}">@include('partials.lucide-icon', ['name' => 'briefcase', 'size' => 16])Jobs</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('admin.mentorship.index') }}">@include('partials.lucide-icon', ['name' => 'handshake', 'size' => 17])Mentorship</a></li>
                                <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('admin.mentorship-groups.index') }}">@include('partials.lucide-icon', ['name' => 'users-round', 'size' => 17])Groups</a></li>
                                <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('admin.donations.index') }}">@include('partials.lucide-icon', ['name' => 'banknote', 'size' => 17])Donations</a></li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">@include('partials.lucide-icon', ['name' => 'settings', 'size' => 17])System</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.reports.index') }}">@include('partials.lucide-icon', ['name' => 'bar-chart-3', 'size' => 16])Reports</a></li>
                                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.audit-logs.index') }}">@include('partials.lucide-icon', ['name' => 'scroll-text', 'size' => 16])Audit Logs</a></li>
                                    </ul>
                                </li>
                            @endif
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav align-items-lg-center gap-lg-2 ms-lg-auto">
                    @include('partials.user-nav-auth')
                </ul>
            </div>
        </div>
    </nav>
    @endif
    @if($isPortalUser)
        <div class="ams-portal-accent-stripe" aria-hidden="true"></div>
    @endif

    <main class="container pb-4{{ $isPortalUser ? ' ams-portal-main' : '' }}">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="border-top py-3 mt-4{{ $isPortalUser ? ' ams-portal-footer' : '' }}">
        <div class="container text-center small text-muted">
            &copy; {{ date('Y') }} {{ config('app.name') }}
            @auth
                @unless($isPortalUser)
                    <span class="mx-2" aria-hidden="true">·</span>
                    @include('partials.logout-form', [
                        'formClass' => 'd-inline',
                        'buttonClass' => 'ams-footer-logout',
                        'label' => 'Log Out',
                    ])
                @endunless
            @endauth
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.lucide-scripts')
    @stack('scripts')
</body>
</html>
