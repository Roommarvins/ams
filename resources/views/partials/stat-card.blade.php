<div class="col-12 col-sm-6 col-md-{{ $cols ?? 4 }}">
    <div class="card h-100 stat-card{{ isset($accent) ? ' stat-card--' . $accent : '' }}">
        <div class="card-body py-3 px-3">
            @isset($icon)
                <div class="stat-card-icon{{ isset($accent) ? ' stat-card-icon--' . $accent : '' }}" aria-hidden="true">
                    @include('partials.lucide-icon', ['name' => $icon, 'size' => 18])
                </div>
            @endisset
            <div class="text-muted small text-uppercase">{{ $label }}</div>
            <div class="fs-4 fw-semibold mb-0">{{ $value }}</div>
            @isset($subtitle)
                <div class="small text-muted">{{ $subtitle }}</div>
            @endisset
        </div>
    </div>
</div>
