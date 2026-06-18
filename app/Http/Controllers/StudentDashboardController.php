<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\MentorshipGroup;
use App\Services\ConversationService;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function __invoke(ConversationService $conversationService): View
    {
        $user = auth()->user();

        $myGroups = MentorshipGroup::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', $user->id))
            ->whereIn('status', [MentorshipGroup::STATUS_ACTIVE, MentorshipGroup::STATUS_COMPLETED])
            ->with(['mentor', 'conversation'])
            ->withCount('members')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboards.student', [
            'stats' => [
                'announcements' => Announcement::published()->count(),
                'events' => Event::where('event_date', '>=', now())->count(),
                'mentorship_requests' => $user->mentorshipRequestsAsStudent()->count(),
                'mentorship_pending' => $user->mentorshipRequestsAsStudent()->where('status', 'pending')->count(),
                'my_groups' => MentorshipGroup::whereHas('members', fn ($q) => $q->where('user_id', $user->id))->count(),
                'unread_messages' => $conversationService->unreadCount($user),
            ],
            'myGroups' => $myGroups,
            'latestAnnouncements' => Announcement::published()->latest('published_at')->take(3)->get(),
        ]);
    }
}
