<div class="portal-empty-state{{ !empty($class) ? ' ' . $class : '' }}">
    @include('partials.lucide-icon', ['name' => $icon ?? 'inbox', 'size' => $iconSize ?? 32, 'class' => 'portal-empty-state__icon'])
    <p class="portal-empty-state__title mb-1">{{ $title }}</p>
    @isset($message)
        <p class="portal-empty-state__message mb-0">{{ $message }}</p>
    @endisset
    @if(!empty($actionHref) && !empty($actionLabel))
        <a href="{{ $actionHref }}" class="btn btn-sm portal-btn-primary mt-3">{{ $actionLabel }}</a>
    @endif
</div>
