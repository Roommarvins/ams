<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\MentorshipRequest;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ConversationService
{
    public function createForMentorship(MentorshipRequest $mentorshipRequest): Conversation
    {
        return DB::transaction(function () use ($mentorshipRequest) {
            $conversation = Conversation::firstOrCreate(
                [
                    'type' => Conversation::TYPE_MENTORSHIP,
                    'mentorship_request_id' => $mentorshipRequest->id,
                ],
                [
                    'peer_user_low_id' => null,
                    'peer_user_high_id' => null,
                    'mentorship_group_id' => null,
                ]
            );

            if ($conversation->wasRecentlyCreated) {
                AuditLog::record('conversation.created', $conversation);
            }

            return $conversation;
        });
    }

    public function findOrCreateAlumniPeerConversation(User $alumniA, User $alumniB): Conversation
    {
        $this->assertAlumniPeerMessagingAllowed($alumniA, $alumniB);

        $lowId = min($alumniA->id, $alumniB->id);
        $highId = max($alumniA->id, $alumniB->id);

        return DB::transaction(function () use ($lowId, $highId) {
            $conversation = Conversation::firstOrCreate(
                [
                    'type' => Conversation::TYPE_ALUMNI_PEER,
                    'peer_user_low_id' => $lowId,
                    'peer_user_high_id' => $highId,
                ],
                [
                    'mentorship_request_id' => null,
                    'mentorship_group_id' => null,
                ]
            );

            if ($conversation->wasRecentlyCreated) {
                foreach ([$lowId, $highId] as $userId) {
                    ConversationParticipant::firstOrCreate([
                        'conversation_id' => $conversation->id,
                        'user_id' => $userId,
                    ]);
                }

                AuditLog::record('conversation.alumni_peer.created', $conversation);
            }

            return $conversation;
        });
    }

    public function assertAlumniPeerMessagingAllowed(User $alumniA, User $alumniB): void
    {
        if ($alumniA->id === $alumniB->id) {
            throw new InvalidArgumentException('You cannot message yourself.');
        }

        foreach ([$alumniA, $alumniB] as $user) {
            if (! $user->isAlumni() || ! $user->isApproved()) {
                throw new InvalidArgumentException('Only approved alumni can use alumni messaging.');
            }
        }
    }

    public function ensureConversationExists(MentorshipRequest $mentorshipRequest): ?Conversation
    {
        if (! in_array($mentorshipRequest->status, ['accepted', 'completed'], true)) {
            return null;
        }

        if (! $mentorshipRequest->alumni_id) {
            return null;
        }

        return $this->createForMentorship($mentorshipRequest);
    }

    public function markMessagesAsRead(Conversation $conversation, User $user): void
    {
        Message::where('conversation_id', $conversation->id)
            ->where('user_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function unreadCount(User $user): int
    {
        if (! $user->isStudent() && ! $user->isAlumni()) {
            return 0;
        }

        return Message::query()
            ->where(function ($query) use ($user) {
                $query->whereHas('conversation', function ($conversationQuery) use ($user) {
                    $conversationQuery->where('type', Conversation::TYPE_MENTORSHIP)
                        ->whereHas('mentorshipRequest', function ($mentorshipQuery) use ($user) {
                            if ($user->isStudent()) {
                                $mentorshipQuery->where('student_id', $user->id);
                            } else {
                                $mentorshipQuery->where('alumni_id', $user->id);
                            }
                        });
                })->orWhereHas('conversation', function ($conversationQuery) use ($user) {
                    $conversationQuery->where('type', Conversation::TYPE_ALUMNI_PEER)
                        ->whereHas('participants', fn ($participantQuery) => $participantQuery->where('user_id', $user->id));
                })->orWhereHas('conversation', function ($conversationQuery) use ($user) {
                    $conversationQuery->where('type', Conversation::TYPE_MENTORSHIP_GROUP)
                        ->whereHas('participants', fn ($participantQuery) => $participantQuery->where('user_id', $user->id))
                        ->whereHas('mentorshipGroup', function ($groupQuery) {
                            $groupQuery->whereIn('status', ['active', 'completed']);
                        });
                });
            })
            ->where('user_id', '!=', $user->id)
            ->whereNull('read_at')
            ->count();
    }

    public function conversationsForUser(User $user, ?string $filter = null): Collection
    {
        $query = Conversation::query()
            ->with([
                'mentorshipRequest.student',
                'mentorshipRequest.alumni',
                'mentorshipGroup.mentor',
                'mentorshipGroup.members',
                'peerUserLow',
                'peerUserHigh',
                'messages' => fn ($messageQuery) => $messageQuery->latest()->limit(1),
            ])
            ->withCount([
                'messages as unread_count' => function ($messageQuery) use ($user) {
                    $messageQuery->where('user_id', '!=', $user->id)->whereNull('read_at');
                },
            ])
            ->withMax('messages as last_message_at', 'created_at');

        if ($user->isStudent()) {
            $query->where(function ($scope) use ($user) {
                $scope->where(function ($mentorshipScope) use ($user) {
                    $mentorshipScope->where('type', Conversation::TYPE_MENTORSHIP)
                        ->whereHas('mentorshipRequest', function ($mentorshipQuery) use ($user) {
                            $mentorshipQuery->whereIn('status', ['accepted', 'completed'])
                                ->where('student_id', $user->id);
                        });
                })->orWhere(function ($groupScope) use ($user) {
                    $groupScope->where('type', Conversation::TYPE_MENTORSHIP_GROUP)
                        ->whereHas('participants', fn ($participantQuery) => $participantQuery->where('user_id', $user->id))
                        ->whereHas('mentorshipGroup', function ($groupQuery) {
                            $groupQuery->whereIn('status', ['active', 'completed']);
                        });
                });
            });

            if ($filter === Conversation::TYPE_MENTORSHIP) {
                $query->where('type', Conversation::TYPE_MENTORSHIP);
            } elseif ($filter === Conversation::TYPE_MENTORSHIP_GROUP) {
                $query->where('type', Conversation::TYPE_MENTORSHIP_GROUP);
            }
        } elseif ($user->isAlumni()) {
            $query->where(function ($typeQuery) use ($user) {
                $typeQuery->where(function ($mentorshipQuery) use ($user) {
                    $mentorshipQuery->where('type', Conversation::TYPE_MENTORSHIP)
                        ->whereHas('mentorshipRequest', function ($requestQuery) use ($user) {
                            $requestQuery->whereIn('status', ['accepted', 'completed'])
                                ->where('alumni_id', $user->id);
                        });
                })->orWhere(function ($peerQuery) use ($user) {
                    $peerQuery->where('type', Conversation::TYPE_ALUMNI_PEER)
                        ->whereHas('participants', fn ($participantQuery) => $participantQuery->where('user_id', $user->id));
                })->orWhere(function ($groupQuery) use ($user) {
                    $groupQuery->where('type', Conversation::TYPE_MENTORSHIP_GROUP)
                        ->whereHas('participants', fn ($participantQuery) => $participantQuery->where('user_id', $user->id))
                        ->whereHas('mentorshipGroup', function ($groupStatusQuery) {
                            $groupStatusQuery->whereIn('status', ['active', 'completed']);
                        });
                });
            });

            if ($filter === Conversation::TYPE_MENTORSHIP) {
                $query->where('type', Conversation::TYPE_MENTORSHIP);
            } elseif ($filter === Conversation::TYPE_ALUMNI_PEER) {
                $query->where('type', Conversation::TYPE_ALUMNI_PEER);
            } elseif ($filter === Conversation::TYPE_MENTORSHIP_GROUP) {
                $query->where('type', Conversation::TYPE_MENTORSHIP_GROUP);
            }
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query->orderByDesc('last_message_at')->get();
    }
}
