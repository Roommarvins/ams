<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    public const TYPE_MENTORSHIP = 'mentorship';

    public const TYPE_ALUMNI_PEER = 'alumni_peer';

    public const TYPE_MENTORSHIP_GROUP = 'mentorship_group';

    protected $fillable = [
        'type',
        'mentorship_request_id',
        'peer_user_low_id',
        'peer_user_high_id',
        'mentorship_group_id',
    ];

    public function isMentorship(): bool
    {
        return $this->type === self::TYPE_MENTORSHIP;
    }

    public function isAlumniPeer(): bool
    {
        return $this->type === self::TYPE_ALUMNI_PEER;
    }

    public function isMentorshipGroup(): bool
    {
        return $this->type === self::TYPE_MENTORSHIP_GROUP;
    }

    public function mentorshipGroup(): BelongsTo
    {
        return $this->belongsTo(MentorshipGroup::class);
    }

    public function mentorshipRequest(): BelongsTo
    {
        return $this->belongsTo(MentorshipRequest::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function participantUsers(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class)->with('user');
    }

    public function peerUserLow(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peer_user_low_id');
    }

    public function peerUserHigh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peer_user_high_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function displayTitle(?User $viewer = null): string
    {
        if ($this->isMentorshipGroup()) {
            return $this->mentorshipGroup?->title ?? 'Group chat';
        }

        $viewer ??= auth()->user();

        return $viewer ? ($this->otherParticipant($viewer)?->name ?? 'Conversation') : 'Conversation';
    }

    public function memberCount(): ?int
    {
        if ($this->isMentorshipGroup()) {
            return $this->mentorshipGroup?->memberCount();
        }

        return null;
    }

    public function otherParticipant(User $user): ?User
    {
        if ($this->isMentorshipGroup()) {
            return null;
        }

        if ($this->isAlumniPeer()) {
            if ($this->peer_user_low_id === $user->id) {
                return $this->peerUserHigh;
            }

            if ($this->peer_user_high_id === $user->id) {
                return $this->peerUserLow;
            }

            return null;
        }

        $request = $this->mentorshipRequest;

        if (! $request) {
            return null;
        }

        if ($request->student_id === $user->id) {
            return $request->alumni;
        }

        if ($request->alumni_id === $user->id) {
            return $request->student;
        }

        return null;
    }

    public function subtitle(): ?string
    {
        if ($this->isMentorshipGroup()) {
            $group = $this->mentorshipGroup;

            return $group
                ? $group->field_of_interest.' · '.$group->memberCount().' members'
                : 'Mentorship group';
        }

        if ($this->isAlumniPeer()) {
            return 'Alumni connection';
        }

        return $this->mentorshipRequest?->field_of_interest;
    }

    public function isReadOnly(): bool
    {
        if ($this->isAlumniPeer()) {
            return false;
        }

        if ($this->isMentorshipGroup()) {
            return $this->mentorshipGroup?->isCompleted() ?? false;
        }

        return $this->mentorshipRequest?->status === 'completed';
    }
}
