<div class="portal-page-header mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            @if($showGreeting ?? false)
                @include('partials.portal-greeting', ['as' => 'lead', 'name' => $name ?? null])
            @endif
            <h1 class="portal-page-title h3 mb-1">{{ $title }}</h1>
            @isset($subtitle)
                <p class="portal-page-subtitle mb-0">{{ $subtitle }}</p>
            @endisset
        </div>
        @isset($actions)
            <div class="portal-page-actions d-flex flex-wrap gap-2 align-items-center">
                {!! $actions !!}
            </div>
        @endisset
    </div>
</div>
