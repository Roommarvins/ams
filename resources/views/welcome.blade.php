<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — Alumni Portal</title>
    @include('partials.htu-favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/ams-design.css') }}" rel="stylesheet">
</head>
<body class="bg-light landing-body">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom ams-nav landing-nav">
        <div class="container landing-nav-inner">
            @include('partials.htu-brand', ['class' => 'navbar-brand'])
            <button class="navbar-toggler ams-nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="landingNav">
                <ul class="navbar-nav ms-lg-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ auth()->user()->homeRoute() }}">Dashboard</a>
                        </li>
                        @include('partials.user-nav-auth')
                    @else
                        <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
                @guest
                    <div class="d-none d-lg-flex gap-2 ms-lg-3 landing-nav-actions">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm landing-btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm landing-btn-primary">Register</a>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <section class="landing-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <p class="landing-hero__eyebrow">Ho Technical University</p>
                    <h1 class="landing-hero__title">Connect. Grow. Give back.</h1>
                    <p class="landing-hero__sub">The HTU Alumni Management System brings graduates, students, and administrators together for networking, events, mentorship, and more.</p>
                    @guest
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <a href="{{ route('login') }}" class="btn landing-btn-outline btn-lg">Login</a>
                            <a href="{{ route('register') }}" class="btn landing-btn-primary btn-lg">Register</a>
                        </div>
                    @else
                        <a href="{{ auth()->user()->homeRoute() }}" class="btn landing-btn-primary btn-lg mb-4">Go to Dashboard</a>
                    @endguest
                    <div class="landing-hero-stats row g-3">
                        <div class="col-4">
                            <div class="landing-stat">
                                <strong data-count-to="{{ $graduateCount }}" data-suffix="+">0+</strong>
                                <span>Verified graduates</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="landing-stat">
                                <strong data-count-to="{{ $eventCount }}">0</strong>
                                <span>Upcoming events</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="landing-stat">
                                <strong>Mentorship</strong>
                                <span>Alumni &amp; students</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="landing-hero__visual">
                        <img src="{{ asset('images/htu/campus-hero.jpg') }}" alt="HTU campus" class="landing-hero__img" width="800" height="400" loading="eager">
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(!empty($galleryImages))
    <section class="landing-gallery py-5">
        <div class="container">
            <p class="landing-gallery__eyebrow text-center">Campus &amp; community</p>
            <h2 class="landing-section-title text-center mb-4">Life at HTU</h2>
            <div class="landing-gallery-mosaic">
                @foreach($galleryImages as $index => $image)
                    <figure class="landing-gallery-mosaic__item landing-gallery-mosaic__item--{{ $index + 1 }}">
                        <img
                            src="{{ asset($image['path']) }}"
                            alt="{{ $image['alt'] }}"
                            class="landing-gallery-mosaic__img"
                            loading="lazy"
                            width="640"
                            height="480"
                        >
                        <figcaption class="landing-gallery-mosaic__caption">{{ $image['caption'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="landing-features py-5">
        <div class="container">
            <h2 class="landing-section-title text-center mb-4">Everything you need as an alumnus</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="landing-feature-card h-100">
                        @include('partials.lucide-icon', ['name' => 'network', 'size' => 28, 'class' => 'landing-feature-icon'])
                        <h3 class="h5">Alumni network</h3>
                        <p class="mb-0">Find classmates, message peers, and stay connected across departments and graduation years.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="landing-feature-card h-100">
                        @include('partials.lucide-icon', ['name' => 'calendar', 'size' => 28, 'class' => 'landing-feature-icon'])
                        <h3 class="h5">Events &amp; reunions</h3>
                        <p class="mb-0">Discover homecomings, workshops, and campus gatherings — RSVP in a few clicks.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="landing-feature-card h-100">
                        @include('partials.lucide-icon', ['name' => 'handshake', 'size' => 28, 'class' => 'landing-feature-icon'])
                        <h3 class="h5">Mentorship</h3>
                        <p class="mb-0">Students connect with experienced alumni; mentors guide the next generation of HTU graduates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($spotlightAlumni->isNotEmpty())
    <section class="landing-alumni py-5 bg-white">
        <div class="container">
            <p class="landing-gallery__eyebrow">Alumni spotlight</p>
            <h2 class="landing-section-title mb-4">Meet our alumni</h2>
            <div id="alumniSpotlightCarousel" class="carousel slide landing-alumni-carousel d-md-none" data-bs-ride="carousel">
                <div class="carousel-indicators landing-alumni-carousel__indicators">
                    @foreach($spotlightAlumni as $index => $alumnus)
                        <button
                            type="button"
                            data-bs-target="#alumniSpotlightCarousel"
                            data-bs-slide-to="{{ $index }}"
                            @class(['active' => $index === 0])
                            aria-label="Alumni slide {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach($spotlightAlumni as $index => $alumnus)
                        @php $profile = $alumnus->alumniProfile; @endphp
                        <div @class(['carousel-item', 'active' => $index === 0])>
                            <div class="landing-alumni-carousel__card">
                                <div class="landing-alumni-carousel__photo-wrap">
                                    @include('partials.avatar-initials', ['user' => $alumnus, 'size' => 'lg', 'class' => 'landing-alumni-carousel__photo'])
                                </div>
                                <div class="landing-alumni-carousel__body">
                                    <h3 class="h4 mb-2">{{ $alumnus->name }}</h3>
                                    @if($profile?->job_title || $profile?->company)
                                        <p class="landing-alumni-carousel__role mb-2">{{ trim(($profile->job_title ?? '').($profile->job_title && $profile->company ? ' · ' : '').($profile->company ?? '')) }}</p>
                                    @endif
                                    @if($profile?->graduation_year)
                                        <p class="small text-muted mb-2">Class of {{ $profile->graduation_year }}</p>
                                    @endif
                                    @if($profile?->bio)
                                        <p class="mb-0 text-muted">{{ Str::limit($profile->bio, 140) }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev landing-alumni-carousel__control" type="button" data-bs-target="#alumniSpotlightCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous alumni</span>
                </button>
                <button class="carousel-control-next landing-alumni-carousel__control" type="button" data-bs-target="#alumniSpotlightCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next alumni</span>
                </button>
            </div>
            <div class="row g-3 mt-4 landing-alumni-grid d-none d-md-flex">
                @foreach($spotlightAlumni as $alumnus)
                    @php $profile = $alumnus->alumniProfile; @endphp
                    <div class="col-md-6 col-lg-6">
                        <div class="landing-alumni-card text-center h-100">
                            <div class="landing-alumni-card__photo-wrap">
                                @include('partials.avatar-initials', ['user' => $alumnus, 'size' => 'lg', 'class' => 'landing-alumni-card__photo'])
                            </div>
                            <h3 class="h6 mt-3 mb-1">{{ $alumnus->name }}</h3>
                            @if($profile?->job_title || $profile?->company)
                                <p class="small text-muted mb-0">{{ trim(($profile->job_title ?? '').($profile->job_title && $profile->company ? ' · ' : '').($profile->company ?? '')) }}</p>
                            @endif
                            @if($profile?->graduation_year)
                                <p class="small text-muted mb-0">Class of {{ $profile->graduation_year }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($successStories->isNotEmpty())
    <section class="landing-stories py-5">
        <div class="container">
            <h2 class="landing-section-title mb-4">Alumni success stories</h2>
            <div class="row g-4">
                @foreach($successStories as $alumnus)
                    @php $profile = $alumnus->alumniProfile; @endphp
                    <div class="col-md-4">
                        <blockquote class="landing-story-card h-100">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                @include('partials.avatar-initials', ['user' => $alumnus, 'size' => 'sm'])
                                <div>
                                    <strong class="d-block">{{ $alumnus->name }}</strong>
                                    <span class="small text-muted">{{ $profile->job_title }} @ {{ $profile->company }}</span>
                                </div>
                            </div>
                            <p class="mb-0">“{{ Str::limit($profile->bio, 160) }}”</p>
                        </blockquote>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="landing-grad-banner">
        @if(!empty($gradStripImages))
        <div class="landing-grad-strip" aria-hidden="true">
            <div class="landing-grad-strip__track">
                @foreach(array_merge($gradStripImages, $gradStripImages) as $path)
                    <img src="{{ asset($path) }}" alt="" class="landing-grad-strip__img" loading="lazy" width="320" height="200">
                @endforeach
            </div>
        </div>
        @endif
        <div class="container text-center py-5">
            <h2 class="h3 text-white mb-2">Proud HTU graduates since 1871</h2>
            <p class="text-white-50 mb-0">Join thousands of alumni building careers across Ghana and beyond.</p>
        </div>
    </section>

    @guest
    <section class="landing-cta-section py-5">
        <div class="container text-center">
            <h2 class="landing-section-title mb-3">Ready to join the community?</h2>
            <p class="text-muted mb-4">Register with your HTU credentials and connect with fellow graduates.</p>
            <a href="{{ route('register') }}" class="btn landing-btn-primary btn-lg">Create your account</a>
        </div>
    </section>
    @endguest

    <footer class="landing-footer border-top py-4 mt-auto">
        <div class="container text-center small text-muted">
            <div class="landing-footer__brand mb-2">
                @include('partials.htu-brand', ['class' => 'landing-footer__logo justify-content-center'])
            </div>
            &copy; {{ date('Y') }} {{ config('app.name') }}
            @auth
                <span class="mx-2" aria-hidden="true">·</span>
                @include('partials.logout-form', [
                    'formClass' => 'd-inline',
                    'buttonClass' => 'ams-footer-logout',
                    'label' => 'Log Out',
                ])
            @endauth
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.lucide-scripts')
    <script src="{{ asset('js/landing-countup.js') }}" defer></script>
</body>
</html>
