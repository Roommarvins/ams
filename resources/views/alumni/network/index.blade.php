@extends('layouts.ams')

@section('title', 'Alumni Network')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Alumni Network',
    'subtitle' => 'Connect with fellow HTU graduates. Message any approved alumnus instantly.',
])
<p class="small text-muted mb-4">Location shows where an alumnus is based today, not where HTU is located.</p>

@if($suggestions->isNotEmpty())
<div class="card mb-4">
    <div class="card-header bg-transparent border-bottom px-4 py-3" style="border-color: rgba(106,103,206,0.1) !important;">
        <h2 class="h5 mb-0">People you may know</h2>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            @foreach($suggestions as $suggestion)
                @php $alumnus = $suggestion['user']; $profile = $alumnus->alumniProfile; @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                @include('partials.avatar-initials', ['user' => $alumnus, 'size' => 'sm'])
                                <h3 class="h6 mb-0">{{ $alumnus->name }}</h3>
                            </div>
                            @if($profile?->job_title || $profile?->company)
                                <p class="small text-muted mb-2">
                                    {{ trim(($profile->job_title ?? '') . ($profile->job_title && $profile->company ? ' at ' : '') . ($profile->company ?? '')) }}
                                </p>
                            @endif
                            @if($profile?->department || $profile?->graduation_year)
                                <p class="small text-muted mb-2">
                                    {{ $profile->department }}{{ $profile->department && $profile->graduation_year ? ' · ' : '' }}{{ $profile->graduation_year ? 'Class of ' . $profile->graduation_year : '' }}
                                </p>
                            @endif
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach($suggestion['reasons'] as $reason)
                                    <span class="badge bg-light text-dark border">{{ $reason }}</span>
                                @endforeach
                            </div>
                            <form method="POST" action="{{ route('alumni.network.message', $alumnus) }}" class="mt-auto">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm w-100">Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-header bg-transparent border-bottom px-4 py-3" style="border-color: rgba(106,103,206,0.1) !important;">
        <h2 class="h5 mb-0">Browse Alumni</h2>
    </div>
    <div class="card-body p-4 border-bottom">
        <form method="GET" action="{{ route('alumni.network.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] }}" placeholder="Name, company, programme...">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Department</label>
                <input type="text" name="department" class="form-control" value="{{ $filters['department'] }}" placeholder="e.g. Computer Science">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Graduation year</label>
                <input type="text" name="year" class="form-control" value="{{ $filters['year'] }}" maxlength="4" placeholder="2020">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('alumni.network.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
    <div class="list-group list-group-flush">
        @forelse($alumni as $alumnus)
            @php $profile = $alumnus->alumniProfile; @endphp
            <div class="list-group-item px-4 py-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="d-flex gap-3">
                        @include('partials.avatar-initials', ['user' => $alumnus, 'size' => 'sm'])
                        <div>
                        <div class="fw-semibold">{{ $alumnus->name }}</div>
                        @if($profile?->job_title || $profile?->company)
                            <div class="small text-muted">{{ $profile->job_title }}{{ $profile->job_title && $profile->company ? ' · ' : '' }}{{ $profile->company }}</div>
                        @endif
                        <div class="small text-muted">
                            @if($profile?->department){{ $profile->department }}@endif
                            @if($profile?->programme){{ $profile->department ? ' · ' : '' }}{{ $profile->programme }}@endif
                            @if($profile?->graduation_year){{ ($profile->department || $profile->programme) ? ' · ' : '' }}Class of {{ $profile->graduation_year }}@endif
                            @if($profile?->location) · Based in {{ $profile->location }}@endif
                        </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('alumni.network.message', $alumnus) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">Message</button>
                    </form>
                </div>
            </div>
        @empty
            @include('partials.portal-empty-state', [
                'icon' => 'users',
                'title' => 'No alumni match your filters',
                'message' => 'Try broadening your search or clearing filters to discover more graduates.',
                'actionHref' => route('alumni.network.index'),
                'actionLabel' => 'Clear filters',
                'class' => 'py-5',
            ])
        @endforelse
    </div>
    @if($alumni->hasPages())
        <div class="card-footer bg-transparent border-top px-4 py-3">
            {{ $alumni->links() }}
        </div>
    @endif
</div>
@endsection
