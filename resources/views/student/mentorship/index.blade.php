@extends('layouts.ams')

@section('title', 'Request Mentorship')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Mentorship',
    'subtitle' => 'Search alumni mentors and describe what you hope to learn.',
])

@php
    $activeTab = $errors->any() && ! old('alumni_id') ? 'requests' : 'find';
    if ($errors->has('alumni_id') || old('alumni_id')) {
        $activeTab = 'find';
    }
@endphp

<ul class="nav nav-tabs mentorship-tabs mb-4" id="mentorshipTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'find' ? 'active' : '' }}"
                id="find-mentor-tab"
                data-bs-toggle="tab"
                data-bs-target="#find-mentor-pane"
                type="button"
                role="tab"
                aria-controls="find-mentor-pane"
                aria-selected="{{ $activeTab === 'find' ? 'true' : 'false' }}">
            Find a mentor
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link {{ $activeTab === 'requests' ? 'active' : '' }}"
                id="my-requests-tab"
                data-bs-toggle="tab"
                data-bs-target="#my-requests-pane"
                type="button"
                role="tab"
                aria-controls="my-requests-pane"
                aria-selected="{{ $activeTab === 'requests' ? 'true' : 'false' }}">
            My requests
            @if($requests->total() > 0)
                <span class="badge portal-badge-soft ms-1">{{ $requests->total() }}</span>
            @endif
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade {{ $activeTab === 'find' ? 'show active' : '' }}"
         id="find-mentor-pane"
         role="tabpanel"
         aria-labelledby="find-mentor-tab">
        <div class="admin-card">
            <div class="card-header border-0 pt-3 px-4">
                <h2 class="h5 mb-0">Request a Mentor</h2>
            </div>
            <div class="card-body px-4 pb-4">
                <form method="POST" action="{{ route('student.mentorship.store') }}" id="mentorshipRequestForm" novalidate>
                    @csrf
                    <input type="hidden" name="alumni_id" id="alumni_id" value="{{ old('alumni_id') }}">

                    <div class="mentor-search-wrapper mb-3">
                        <label for="mentorSearch" class="form-label">Step 1 — Find a mentor</label>
                        <input type="search"
                               id="mentorSearch"
                               class="form-control"
                               placeholder="Search by name, company, role, department..."
                               autocomplete="off"
                               aria-describedby="mentorSearchHint">
                        <div id="mentorSearchHint" class="form-text">Type at least 2 characters to search.</div>
                        <div id="mentorSearchResults" class="mentor-search-results" aria-live="polite" hidden></div>
                    </div>

                    <div id="selectedMentorCard"
                         class="mentor-selected-card mb-4 {{ $selectedAlumni ? '' : 'd-none' }}"
                         aria-live="polite">
                        <div class="mentor-selected-card__avatar" id="selectedMentorAvatar">
                            @if($selectedAlumni)
                                @if($selectedAlumni->avatarUrl())
                                    <img src="{{ $selectedAlumni->avatarUrl() }}" alt="" width="48" height="48">
                                @else
                                    <span class="mentor-avatar-initials">{{ $selectedAlumni->initials() }}</span>
                                @endif
                            @endif
                        </div>
                        <div class="mentor-selected-card__body">
                            <div class="mentor-selected-card__name" id="selectedMentorName">
                                {{ $selectedAlumni?->name }}
                            </div>
                            <div class="mentor-selected-card__meta" id="selectedMentorMeta">
                                @if($selectedAlumni)
                                    {{ collect([
                                        $selectedAlumni->alumniProfile?->job_title,
                                        $selectedAlumni->alumniProfile?->company,
                                        $selectedAlumni->alumniProfile?->department,
                                        $selectedAlumni->alumniProfile?->industry,
                                    ])->filter()->join(' · ') }}
                                @endif
                            </div>
                            <div class="mentor-selected-card__actions">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="selectedMentorViewBtn">View profile</button>
                                <button type="button" class="btn btn-sm btn-link" id="selectedMentorChangeBtn">Change</button>
                            </div>
                        </div>
                    </div>

                    @error('alumni_id')<div class="text-danger small mb-3" id="alumniIdError">{{ $message }}</div>@enderror

                    <div class="mb-3">
                        <label for="field_of_interest" class="form-label">Step 2 — Field of interest</label>
                        <input type="text"
                               name="field_of_interest"
                               id="field_of_interest"
                               class="form-control @error('field_of_interest') is-invalid @enderror"
                               value="{{ old('field_of_interest') }}"
                               required>
                        @error('field_of_interest')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message"
                                  id="message"
                                  rows="3"
                                  class="form-control @error('message') is-invalid @enderror"
                                  required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary" id="mentorshipSubmitBtn">Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <div class="tab-pane fade {{ $activeTab === 'requests' ? 'show active' : '' }}"
         id="my-requests-pane"
         role="tabpanel"
         aria-labelledby="my-requests-tab">
        <div class="admin-card">
            <div class="card-header border-0 pt-3 px-4">
                <h2 class="h5 mb-0">My Requests</h2>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($requests as $request)
                    @include('student.mentorship.partials.request-card', ['request' => $request])
                @empty
                    @include('partials.portal-empty-state', [
                        'illustration' => 'images/illustrations/empty-mentorship.svg',
                        'title' => 'No mentorship requests yet',
                        'message' => 'Submit a request using the form to connect with an alumni mentor.',
                    ])
                @endforelse

                @if($requests->hasPages())
                    <div class="mt-3 ams-pagination">{{ $requests->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mentorProfileModal" tabindex="-1" aria-labelledby="mentorProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mentorProfileModalLabel">Alumni mentor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <span class="mentor-modal-avatar" id="mentorModalAvatar"></span>
                    <div>
                        <div class="fw-semibold" id="mentorModalName"></div>
                        <div class="small text-muted" id="mentorModalMeta"></div>
                    </div>
                </div>
                <p class="mb-0" id="mentorModalBio"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="mentorModalSelectBtn">Select mentor</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.AMS_MENTORSHIP_SEARCH_URL = @json(route('student.mentorship.alumni.search'));
    @if($selectedMentorPayload)
    window.AMS_SELECTED_MENTOR = @json($selectedMentorPayload);
    @endif
</script>
<script src="{{ asset('js/mentorship-search.js') }}"></script>
@endpush
