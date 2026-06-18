@php
    $brandClass = $class ?? '';
    $onDark = str_contains($brandClass, 'auth-split-visual');
    $logoWrapClass = 'htu-brand-logo-wrap' . ($onDark ? ' htu-brand-logo-wrap--on-dark' : '');
@endphp
<a href="{{ url('/') }}" class="htu-brand {{ $brandClass }}">
    @if(file_exists(public_path('images/htu/logo.png')))
        <span class="{{ $logoWrapClass }}" aria-hidden="true">
            <img
                src="{{ asset('images/htu/logo.png') }}"
                alt="Ho Technical University"
                class="htu-brand-logo"
                width="40"
                height="40"
            >
        </span>
    @else
        <span class="htu-brand__emblem" aria-hidden="true">HTU</span>
    @endif
    <span class="htu-brand__text">{{ config('app.name', 'HTU AMS') }}</span>
</a>
