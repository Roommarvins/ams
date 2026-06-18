<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MentorshipListRequest;
use App\Http\Requests\Admin\UpdateMentorshipRequestRequest;
use App\Models\AuditLog;
use App\Models\MentorshipRequest;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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
            'alumni' => User::approvedAlumni()->orderBy('name')->get(['id', 'name']),
            'statusFilter' => $validated['status'] ?? null,
        ]);
    }

    public function update(UpdateMentorshipRequestRequest $request, MentorshipRequest $mentorshipRequest, ConversationService $conversationService): RedirectResponse
    {
        $this->authorize('update', $mentorshipRequest);

        $validated = $request->validated();

        if (! empty($validated['alumni_id'])) {
            $alumni = User::approvedAlumni()->find($validated['alumni_id']);
            if (! $alumni) {
                return back()->withErrors(['alumni_id' => 'Selected user must be an approved alumni.'])->withInput();
            }
        }

        DB::transaction(function () use ($mentorshipRequest, $validated, $conversationService) {
            $locked = MentorshipRequest::lockForUpdate()->find($mentorshipRequest->id);
            $locked->forceFill($validated)->save();
            AuditLog::record('mentorship.updated', $locked);

            if (($validated['status'] ?? null) === 'accepted') {
                $conversationService->ensureConversationExists($locked);
            }
        });

        return redirect()->route('admin.mentorship.index')
            ->with('success', 'Mentorship request updated.');
    }
}
