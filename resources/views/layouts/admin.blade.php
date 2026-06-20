<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Admin')</title>
    @include('partials.htu-favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
<body class="admin-shell">
    @include('partials.admin.sidebar')

    <div class="admin-main" id="adminMain">
        @include('partials.admin.topbar')

        <main class="admin-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.lucide-scripts')
    <script src="{{ asset('js/theme-toggle.js') }}"></script>
    <script src="{{ asset('js/admin-ui.js') }}"></script>
    @stack('scripts')
</body>
</html>
