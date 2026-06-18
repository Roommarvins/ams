@extends('layouts.admin')

@section('title', 'Manage Announcements')

@section('content')
@include('partials.admin.page-header', [
    'title' => 'Announcements',
    'subtitle' => 'Create, publish, and manage campus announcements.',
])
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm">
        New Announcement
    </a>
</div>

<div class="admin-card glass-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Published</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    <tr>
                        <td>{{ $announcement->title }}</td>
                        <td>
                            @if($announcement->isPublished())
                                @include('partials.admin.status-badge', ['status' => 'published'])
                            @else
                                @include('partials.admin.status-badge', ['status' => 'draft'])
                            @endif
                        </td>
                        <td>
                            <div class="admin-user-cell">
                                @include('partials.avatar-initials', ['user' => $announcement->creator, 'size' => 'sm'])
                                <div class="admin-user-cell__name">{{ $announcement->creator->name }}</div>
                            </div>
                        </td>
                        <td>{{ $announcement->published_at?->format('M d, Y H:i') ?? '—' }}</td>
                        <td class="text-end">
                            @if(!$announcement->isPublished())
                                <form method="POST" action="{{ route('admin.announcements.publish', $announcement) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Publish</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" class="d-inline" onsubmit="return confirm('Delete this announcement?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted p-4">No announcements yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($announcements->hasPages())
        <div class="card-footer ams-pagination">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
