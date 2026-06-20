@php
    $fullName = trim($name ?? auth()->user()->name);
    $parts = preg_split('/\s+/', $fullName) ?: [];
    $displayName = match (count($parts)) {
        0 => $fullName,
        1 => $parts[0],
        default => $parts[0],
    };
@endphp
@if(($as ?? '') === 'lead')
    @if($hero ?? false)
        <p class="portal-greeting-text mb-0"><strong>@include('partials.user-greeting', ['name' => $displayName])</strong></p>
    @else
        <p class="portal-greeting-text mb-0">@include('partials.user-greeting', ['name' => $displayName])</p>
    @endif
@else
    @include('partials.user-greeting', ['name' => $displayName])
@endif
