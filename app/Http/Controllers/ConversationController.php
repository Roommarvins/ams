<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\ConversationService;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function __construct(
        private ConversationService $conversationService
    ) {}

    public function index(): View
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

        return view('conversations.index', [
            'conversations' => $this->conversationService->conversationsForUser($user, $conversationFilter),
            'filter' => $filter,
        ]);
    }

    public function show(Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $conversation->load([
            'mentorshipRequest.student',
            'mentorshipRequest.alumni',
            'mentorshipGroup.mentor',
            'mentorshipGroup.members.user',
            'peerUserLow',
            'peerUserHigh',
            'messages.user',
        ]);

        $this->conversationService->markMessagesAsRead($conversation, auth()->user());

        return view('conversations.show', [
            'conversation' => $conversation,
            'otherParticipant' => $conversation->otherParticipant(auth()->user()),
            'canSend' => auth()->user()->can('sendMessage', $conversation),
        ]);
    }
}
