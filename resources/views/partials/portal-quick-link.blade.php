<a href="{{ $href }}" class="portal-quick-link h-100">
    <span class="portal-quick-link__icon" aria-hidden="true">
        @include('partials.lucide-icon', ['name' => $icon, 'size' => 20])
    </span>
    <span class="portal-quick-link__label">{{ $label }}</span>
    @if(!empty($badge))
        <span class="badge portal-badge-unread ms-auto">{{ $badge }}</span>
    @endif
</a>
