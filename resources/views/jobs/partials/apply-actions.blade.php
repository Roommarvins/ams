@props(['job', 'compact' => false])

@if($job->hasApplyAction())
    <div class="job-apply-actions{{ $compact ? ' job-apply-actions--compact' : '' }}">
        <a href="{{ $job->applyUrl() }}"
           @if($job->applyViaUrl()) target="_blank" rel="noopener noreferrer" @endif
           class="btn {{ $compact ? 'btn-sm portal-btn-primary' : 'btn-lg portal-btn-primary' }}">
            @include('partials.lucide-icon', ['name' => $job->applyViaUrl() ? 'external-link' : 'mail', 'size' => $compact ? 14 : 18])
            Apply
        </a>
    </div>
@endif
