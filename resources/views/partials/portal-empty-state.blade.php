<div class="portal-empty-state{{ !empty($class) ? ' ' . $class : '' }}">
    @if(!empty($illustration))
        <img src="{{ asset($illustration) }}" alt="" class="portal-empty-state__art" width="120" height="120">
    @else
        @include('partials.lucide-icon', ['name' => $icon ?? 'inbox', 'size' => $iconSize ?? 32, 'class' => 'portal-empty-state__icon'])
    @endif
    <p class="portal-empty-state__title mb-1">{{ $title }}</p>
    @isset($message)
        <p class="portal-empty-state__message mb-0">{{ $message }}</p>
    @endisset
    @if(!empty($actionHref) && !empty($actionLabel))
        <a href="{{ $actionHref }}" class="btn btn-sm portal-btn-primary mt-3">{{ $actionLabel }}</a>
    @endif
</div>
