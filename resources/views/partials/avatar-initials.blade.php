@props(['user', 'size' => 'md', 'class' => ''])

@php
    $sizeClass = match($size) {
        'sm' => 'ams-avatar-initials--sm',
        'lg' => 'ams-avatar-initials--lg',
        default => '',
    };
    $avatarUrl = $user->avatarUrl();
    $extraClass = trim($class);
@endphp

@if($avatarUrl)
    <img src="{{ $avatarUrl }}" alt="" @class(['ams-avatar-photo', $sizeClass, $extraClass]) width="40" height="40">
@else
    <span @class(['ams-avatar-initials', $sizeClass, $extraClass]) aria-hidden="true">{{ $user->initials() }}</span>
@endif
