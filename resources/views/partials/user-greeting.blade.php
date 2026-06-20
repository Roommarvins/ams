@php
    $fullName = trim($name ?? auth()->user()->name);
    $parts = preg_split('/\s+/', $fullName) ?: [];
    $displayName = match (count($parts)) {
        0 => $fullName,
        1 => $parts[0],
        default => $parts[0],
    };
@endphp
Hello, {{ $displayName }}
