<div class="{{ $cols ?? 'col-md-6' }}">
    <div class="card h-100 admin-card admin-chart-card{{ !empty($hero) ? ' admin-chart-card--hero' : '' }}">
        <div class="card-header bg-white d-flex align-items-center">
            @isset($icon)
                @include('partials.lucide-icon', ['name' => $icon, 'size' => 17])
            @endisset
            <h3 class="h6 mb-0">{{ $title }}</h3>
        </div>
        <div class="card-body">
            <div class="admin-chart-container{{ !empty($hero) ? ' admin-chart-hero' : '' }}">
                <canvas id="{{ $id }}" role="img" aria-label="{{ $title }} chart"></canvas>
            </div>
        </div>
    </div>
</div>
