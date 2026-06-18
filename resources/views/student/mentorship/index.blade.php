@extends('layouts.ams')

@section('title', 'Request Mentorship')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Mentorship',
    'subtitle' => 'Request guidance from HTU alumni mentors.',
])

<div class="row g-4 ">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header border-0 pt-3 px-4">
                <h2 class="h5 mb-0">Request a Mentor</h2>
            </div>
            <div class="card-body px-4 pb-4">
                <form method="POST" action="{{ route('student.mentorship.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="field_of_interest" class="form-label">Field of Interest</label>
                        <input type="text" name="field_of_interest" id="field_of_interest"
                               class="form-control @error('field_of_interest') is-invalid @enderror"
                               value="{{ old('field_of_interest') }}" required>
                        @error('field_of_interest')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message" id="message" rows="5"
                                  class="form-control @error('message') is-invalid @enderror"
                                  required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Describe what you hope to learn from a mentor.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-transparent border-bottom px-4 py-3" style="border-color: rgba(106,103,206,0.1) !important;">
                <h2 class="h5 mb-0">My Requests</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Mentor</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{ $request->field_of_interest }}</td>
                                <td>{{ $request->alumni?->name ?? '—' }}</td>
                                <td>
                                    @php
                                        $badge = match($request->status) {
                                            'pending' => 'warning',
                                            'accepted' => 'success',
                                            'declined' => 'danger',
                                            'completed' => 'info',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ ucfirst($request->status) }}</span>
                                </td>
                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    @if(in_array($request->status, ['accepted', 'completed']) && $request->conversation)
                                        <a href="{{ route('conversations.show', $request->conversation) }}" class="btn btn-primary btn-sm">Open Chat</a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="ams-empty-state py-3">
                                        No mentorship requests yet.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
                <div class="card-footer ams-pagination">{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
