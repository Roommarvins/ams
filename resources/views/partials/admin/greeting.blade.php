@php
    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour < 12 => 'Good morning',
        $hour < 17 => 'Good afternoon',
        default => 'Good evening',
    };
@endphp

<div class="admin-greeting mb-4">
    <h1 class="admin-greeting__title">{{ $greeting }}, {{ auth()->user()->name }}</h1>
    @isset($subtitle)
        <p class="admin-greeting__subtitle mb-0">{{ $subtitle }}</p>
    @endisset
</div>
