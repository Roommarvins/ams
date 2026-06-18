<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Login' }} — {{ config('app.name') }}</title>
    @include('partials.htu-favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
<body class="auth-page landing-body">
    @auth
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom ams-nav">
            <div class="container">
                @include('partials.htu-brand', ['class' => 'navbar-brand'])
                <button class="navbar-toggler ams-nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#authUserNav" aria-controls="authUserNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="authUserNav">
                    <ul class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-2">
                        @if(auth()->user()->isApproved())
                            <li class="nav-item">
                                <a class="nav-link d-inline-flex align-items-center" href="{{ auth()->user()->homeRoute() }}">@include('partials.lucide-icon', ['name' => 'layout-dashboard', 'size' => 17])Dashboard</a>
                            </li>
                        @endif
                        @include('partials.user-nav-auth')
                    </ul>
                </div>
            </div>
        </nav>
    @endauth

    <div class="auth-split">
        <div class="auth-split-visual" aria-hidden="true">
            <img src="{{ asset('images/htu/campus-hero.jpg') }}" alt="" class="auth-split-visual__img">
            <div class="auth-split-visual__overlay">
                <p class="auth-split-visual__tagline">Ho Technical University Alumni Portal</p>
            </div>
        </div>
        <div class="auth-split-form">
            <div class="auth-panel">
                <div class="auth-logo mb-3">
                    @include('partials.htu-brand', ['class' => 'auth-logo'])
                </div>
                {{ $slot }}
            </div>
            <p class="auth-page-footer small text-muted">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            @auth
                <div class="text-center mt-2">
                    @include('partials.logout-form', ['buttonClass' => 'ams-btn-logout'])
                </div>
            @endauth
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.lucide-scripts')
    @include('partials.password-toggle-script')
</body>
</html>
