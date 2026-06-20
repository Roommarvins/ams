<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'ip',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'model_type', 'model_id');
    }

    /**
     * @return list<string>
     */
    public static function knownActions(): array
    {
        return array_values(array_unique(array_merge(...array_values(self::actionCategories()))));
    }

    /**
     * @return array<string, list<string>>
     */
    public static function actionCategories(): array
    {
        return [
            'Users' => [
                'user.approved',
                'user.rejected',
                'user.auto_approved_graduate',
                'user.auto_approved_student',
            ],
            'Events' => [
                'event.created',
                'event.updated',
                'event.deleted',
            ],
            'Jobs' => [
                'job.created',
                'job.updated',
                'job.deleted',
            ],
            'Announcements' => [
                'announcement.created',
                'announcement.updated',
                'announcement.deleted',
                'announcement.published',
                'announcement_submission.approved',
                'announcement_submission.rejected',
            ],
            'Donations' => [
                'donation.created',
                'donation.updated',
                'donation.deleted',
                'donation.submitted',
            ],
            'Mentorship' => [
                'mentorship.accepted',
                'mentorship.declined',
                'mentorship.updated',
                'mentorship.deleted',
            ],
            'Mentorship Groups' => [
                'mentorship_group.created',
                'mentorship_group.mentor_assigned',
                'mentorship_group.mentor_accepted',
                'mentorship_group.mentor_declined',
                'mentorship_group.completed',
                'mentorship_group.status_updated',
            ],
            'Conversations' => [
                'conversation.created',
                'conversation.alumni_peer.created',
                'conversation.mentorship_group.created',
            ],
            'Messages' => [
                'message.sent',
                'peer.message.sent',
                'message.deleted',
            ],
        ];
    }

    public static function record(string $action, ?Model $model = null, ?int $userId = null): self
    {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'model_type' => $model ? $model->getMorphClass() : null,
            'model_id' => $model?->getKey(),
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
