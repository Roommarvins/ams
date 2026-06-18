<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Donation;
use App\Models\Event;
use App\Models\JobPost;
use App\Models\MentorshipGroup;
use App\Services\AlumniSuggestionService;
use App\Services\ConversationService;
use Illuminate\View\View;

class AlumniDashboardController extends Controller
{
    public function __invoke(AlumniSuggestionService $suggestionService, ConversationService $conversationService): View
    {
        $user = auth()->user();

        $activeGroups = MentorshipGroup::query()
            ->where('alumni_id', $user->id)
            ->where('status', MentorshipGroup::STATUS_ACTIVE)
            ->withCount('members')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboards.alumni', [
            'stats' => [
                'announcements' => Announcement::published()->count(),
                'events' => Event::where('event_date', '>=', now())->count(),
                'jobs' => JobPost::where('status', 'active')->count(),
                'mentorship_pending' => $user->mentorshipRequestsAsAlumni()->where('status', 'pending')->count(),
                'active_groups' => $user->mentorshipGroupsAsMentor()->where('status', MentorshipGroup::STATUS_ACTIVE)->count(),
                'unread_messages' => $conversationService->unreadCount($user),
                'donations_total' => $user->donations()->sum('amount'),
            ],
            'activeGroups' => $activeGroups,
            'latestAnnouncements' => Announcement::published()->latest('published_at')->take(3)->get(),
            'suggestions' => $suggestionService->topSuggestions($user, 5),
        ]);
    }
}
