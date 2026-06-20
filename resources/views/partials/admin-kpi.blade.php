<div class="col-6 col-md-4 col-lg-3">
    @if(!empty($href))
        <a href="{{ $href }}" class="admin-kpi-card admin-kpi-card--link h-100 text-decoration-none">
    @else
        <div class="admin-kpi-card h-100">
    @endif
        <div class="admin-kpi-card__body">
            <div class="admin-kpi-card__meta">
                @isset($icon)
                    <div class="admin-kpi-icon" aria-hidden="true">
                        @include('partials.lucide-icon', ['name' => $icon, 'size' => 16])
                    </div>
                @endisset
                <div class="admin-kpi-label">{{ $label }}</div>
                <div class="admin-kpi-value">{{ $value }}</div>
                @isset($subtitle)
                    <div class="admin-kpi-subtitle">{{ $subtitle }}</div>
                @endisset
                @if(isset($deltaPercent))
                    <div class="admin-kpi-delta {{ !empty($deltaPositive) ? 'admin-kpi-delta--up' : 'admin-kpi-delta--down' }}">
                        @include('partials.lucide-icon', ['name' => !empty($deltaPositive) ? 'trending-up' : 'trending-down', 'size' => 14])
                        {{ !empty($deltaPositive) ? '+' : '-' }}{{ $deltaPercent }}% vs last month
                    </div>
                @endif
            </div>
            @if(!empty($sparklineData))
                <div class="admin-kpi-sparkline-wrap">
                    <canvas class="admin-kpi-sparkline" data-sparkline="@json($sparklineData)" width="72" height="36" aria-hidden="true"></canvas>
                </div>
            @endif
        </div>
    @if(!empty($href))
        </a>
    @else
        </div>
    @endif
</div>
