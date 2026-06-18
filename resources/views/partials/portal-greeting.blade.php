@php
    $hour = (int) now()->timezone(config('app.timezone'))->format('G');
    $timeGreeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $fullName = trim($name ?? auth()->user()->name);
    $parts = preg_split('/\s+/', $fullName) ?: [];
    $displayName = match (count($parts)) {
        0 => $fullName,
        1 => $parts[0],
        2 => $parts[0],
        default => $parts[count($parts) - 1],
    };
@endphp
@if(($as ?? '') === 'lead')
    @if($hero ?? false)
        <p class="portal-greeting-text mb-0"><strong>{{ $timeGreeting }}, {{ $displayName }}</strong></p>
    @else
        <p class="portal-greeting-text mb-0">{{ $timeGreeting }}, <strong>{{ $displayName }}</strong></p>
    @endif
@else
    {{ $timeGreeting }}, {{ $displayName }}
@endif
