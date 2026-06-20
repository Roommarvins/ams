<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\MentorshipGroup;
use App\Services\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function __construct(
        private ConversationService $conversationService
    ) {}

    public function index(): View
    {
        return $this->renderChatHub();
    }

    public function show(Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        return $this->renderChatHub($conversation);
    }

    public function redirectIndex(): RedirectResponse
    {
        return redirect()->route('chat.index', request()->query());
    }

    public function redirectShow(Conversation $conversation): RedirectResponse
    {
        return redirect()->route('chat.show', $conversation);
    }

    private function renderChatHub(?Conversation $activeConversation = null): View
    {
        $this->authorize('viewAny', Conversation::class);

        $user = auth()->user();
        $filter = request()->string('filter')->toString() ?: 'all';

        $allowedFilters = $user->isAlumni()
            ? ['all', Conversation::TYPE_MENTORSHIP, Conversation::TYPE_MENTORSHIP_GROUP, Conversation::TYPE_ALUMNI_PEER]
            : ['all', Conversation::TYPE_MENTORSHIP, Conversation::TYPE_MENTORSHIP_GROUP];

        if (! in_array($filter, $allowedFilters, true)) {
            $filter = 'all';
        }

        $conversationFilter = $filter === 'all' ? null : $filter;

        if ($activeConversation) {
            $activeConversation->load([
                'mentorshipRequest.student',
                'mentorshipRequest.alumni',
                'mentorshipGroup.mentor',
                'mentorshipGroup.members.user',
                'peerUserLow',
                'peerUserHigh',
                'messages' => fn ($messageQuery) => $messageQuery
                    ->withTrashed()
                    ->with(['user', 'replyTo.user', 'reactions', 'pollVotes']),
            ]);

            $this->conversationService->markMessagesAsRead($activeConversation, $user);
        }

        $pendingMentorGroups = collect();
        if ($user->isAlumni()) {
            $pendingMentorGroups = MentorshipGroup::query()
                ->where('alumni_id', $user->id)
                ->where('status', MentorshipGroup::STATUS_PENDING_MENTOR)
                ->orderBy('title')
                ->get();
        }

        return view('chat.index', [
            'conversations' => $this->conversationService->conversationsForUser($user, $conversationFilter),
            'filter' => $filter,
            'activeConversation' => $activeConversation,
            'canSend' => $activeConversation ? $user->can('sendMessage', $activeConversation) : false,
            'pendingMentorGroups' => $pendingMentorGroups,
        ]);
    }
}
