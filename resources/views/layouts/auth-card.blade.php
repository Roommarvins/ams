<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Register' }} — {{ config('app.name') }}</title>
    @include('partials.htu-favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
<body class="auth-page landing-body">
    <div class="auth-split">
        <div class="auth-split-visual" aria-hidden="true">
            <img src="{{ asset('images/htu/campus-hero.jpg') }}" alt="" class="auth-split-visual__img">
            <div class="auth-split-visual__overlay">
                <p class="auth-split-visual__tagline">Join the HTU alumni community</p>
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
        </div>
    </div>
    @include('partials.lucide-scripts')
    @include('partials.password-toggle-script')
</body>
</html>
