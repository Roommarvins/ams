@php
    $roleClass = match($role) {
        'admin' => 'admin-badge--role-admin',
        'alumni' => 'admin-badge--role-alumni',
        'student' => 'admin-badge--role-student',
        default => 'admin-badge--neutral',
    };
@endphp
<span class="admin-badge admin-badge--pill {{ $roleClass }}">{{ ucfirst($role) }}</span>
