@php
    $statusClass = match($status) {
        'approved', 'active', 'published' => 'admin-badge--status-approved',
        'pending', 'draft' => 'admin-badge--status-pending',
        'rejected', 'declined', 'cancelled' => 'admin-badge--status-rejected',
        default => 'admin-badge--neutral',
    };
@endphp
<span class="admin-badge admin-badge--pill {{ $statusClass }}">{{ ucfirst($status) }}</span>
