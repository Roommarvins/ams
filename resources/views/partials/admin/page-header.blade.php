<div class="admin-page-header mb-4 d-flex flex-wrap justify-content-between align-items-start gap-3">
    <div>
        <h1 class="admin-page-header__title h3 mb-1">{{ $title }}</h1>
        @isset($subtitle)
            <p class="admin-page-header__subtitle mb-0">{{ $subtitle }}</p>
        @endisset
    </div>
    @isset($actions)
        <div class="admin-page-header__actions d-flex flex-wrap gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
