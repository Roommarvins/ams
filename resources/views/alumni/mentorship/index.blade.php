@extends('layouts.ams')

@section('title', 'Mentorship Requests')

@section('content')
@include('partials.portal-page-header', [
    'title' => 'Assigned Mentorship Requests',
    'subtitle' => 'Review and respond to student mentorship requests assigned to you.',
])

<div class="card portal-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Field</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                    <tr>
                        <td>{{ $request->student->name }}</td>
                        <td>{{ $request->field_of_interest }}</td>
                        <td class="small">{{ Str::limit($request->message, 80) }}</td>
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
                        <td class="text-end">
                            @if($request->status === 'pending')
                                <form method="POST" action="{{ route('alumni.mentorship.accept', $request) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Accept</button>
                                </form>
                                <form method="POST" action="{{ route('alumni.mentorship.decline', $request) }}" class="d-inline" onsubmit="return confirm('Decline this request?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Decline</button>
                                </form>
                            @elseif(in_array($request->status, ['accepted', 'completed']) && $request->conversation)
                                <a href="{{ route('conversations.show', $request->conversation) }}" class="btn btn-primary btn-sm">Open Chat</a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @include('partials.portal-empty-state', [
                                'icon' => 'handshake',
                                'title' => 'No mentorship requests yet',
                                'message' => 'When students request your guidance, they will appear here.',
                            ])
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
@endsection
