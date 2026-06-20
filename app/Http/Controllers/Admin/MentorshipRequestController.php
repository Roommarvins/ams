<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MentorshipListRequest;
use App\Models\AuditLog;
use App\Models\MentorshipRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MentorshipRequestController extends Controller
{
    public function index(MentorshipListRequest $request): View
    {
        $this->authorize('viewAny', MentorshipRequest::class);

        $validated = $request->validated();

        $query = MentorshipRequest::with(['student', 'alumni'])->latest();

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return view('admin.mentorship.index', [
            'requests' => $query->paginate(15)->withQueryString(),
            'statusFilter' => $validated['status'] ?? null,
        ]);
    }

    public function destroy(MentorshipRequest $mentorshipRequest): RedirectResponse
    {
        $this->authorize('delete', $mentorshipRequest);

        AuditLog::record('mentorship.deleted', $mentorshipRequest);

        $mentorshipRequest->delete();

        return redirect()->route('admin.mentorship.index')
            ->with('success', 'Mentorship request deleted successfully.');
    }
}
