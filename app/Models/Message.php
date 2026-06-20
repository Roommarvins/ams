<?php

namespace App\Models;

use App\Services\ChatAttachmentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use SoftDeletes;

    public const TYPE_TEXT = 'text';

    public const TYPE_IMAGE = 'image';

    public const TYPE_FILE = 'file';

    public const TYPE_VOICE = 'voice';

    public const TYPE_POLL = 'poll';

    protected $fillable = [
        'conversation_id',
        'user_id',
        'reply_to_message_id',
        'body',
        'type',
        'metadata',
        'read_at',
        'edited_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'read_at' => 'datetime',
            'edited_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reply_to_message_id')->withTrashed();
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(MessageReaction::class);
    }

    public function pollVotes(): HasMany
    {
        return $this->hasMany(MessagePollVote::class);
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function isReply(): bool
    {
        return $this->reply_to_message_id !== null;
    }

    public function isDeleted(): bool
    {
        return $this->trashed();
    }

    public function displayBody(): string
    {
        if ($this->trashed()) {
            return 'Message deleted';
        }

        return (string) ($this->body ?? '');
    }

    /**
     * @return array<string, mixed>
     */
    public function toChatArray(?User $viewer = null): array
    {
        $viewer ??= auth()->user();
        $attachmentService = app(ChatAttachmentService::class);

        $reply = null;
        if ($this->reply_to_message_id && $this->relationLoaded('replyTo') && $this->replyTo) {
            $reply = [
                'id' => $this->replyTo->id,
                'user_name' => $this->replyTo->user?->name ?? 'Unknown',
                'body' => $this->replyTo->trashed() ? 'Message deleted' : ($this->replyTo->body ?? ''),
                'type' => $this->replyTo->type,
            ];
        }

        $metadata = $this->metadata ?? [];
        if (in_array($this->type, [self::TYPE_IMAGE, self::TYPE_FILE, self::TYPE_VOICE], true) && ! empty($metadata['path'])) {
            $metadata['url'] = $attachmentService->publicUrl($metadata['path']);
        }

        $reactions = [];
        if ($this->relationLoaded('reactions')) {
            $grouped = $this->reactions->groupBy('emoji');
            foreach ($grouped as $emoji => $items) {
                $reactions[] = [
                    'emoji' => $emoji,
                    'count' => $items->count(),
                    'reacted_by_me' => $viewer ? $items->contains('user_id', $viewer->id) : false,
                ];
            }
        }

        $poll = null;
        if ($this->type === self::TYPE_POLL && ! $this->trashed()) {
            $options = $metadata['options'] ?? [];
            $voteCounts = array_fill(0, count($options), 0);
            $myVote = null;

            if ($this->relationLoaded('pollVotes')) {
                foreach ($this->pollVotes as $vote) {
                    if (isset($voteCounts[$vote->option_index])) {
                        $voteCounts[$vote->option_index]++;
                    }
                    if ($viewer && $vote->user_id === $viewer->id) {
                        $myVote = $vote->option_index;
                    }
                }
            }

            $poll = [
                'question' => $metadata['question'] ?? '',
                'options' => $options,
                'vote_counts' => $voteCounts,
                'my_vote' => $myVote,
                'total_votes' => array_sum($voteCounts),
            ];
        }

        return [
            'id' => $this->id,
            'body' => $this->displayBody(),
            'raw_body' => $this->trashed() ? null : $this->body,
            'type' => $this->type,
            'metadata' => $this->trashed() ? null : $metadata,
            'user_id' => $this->user_id,
            'user_name' => $this->user?->name ?? 'Unknown',
            'created_at' => $this->created_at?->toIso8601String(),
            'edited_at' => $this->edited_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
            'is_mine' => $viewer ? $this->user_id === $viewer->id : false,
            'is_deleted' => $this->trashed(),
            'reply_to' => $reply,
            'reactions' => $reactions,
            'poll' => $poll,
        ];
    }

    public function deleteAttachmentFiles(): void
    {
        $path = $this->metadata['path'] ?? null;

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
