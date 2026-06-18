<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MentorshipGroup extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING_MENTOR = 'pending_mentor';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'title',
        'description',
        'field_of_interest',
        'alumni_id',
        'status',
        'max_students',
        'created_by',
        'admin_notes',
    ];

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'alumni_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): HasMany
    {
        return $this->hasMany(MentorshipGroupMember::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(MentorshipGroupMember::class)->where('role', 'student');
    }

    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isPendingMentor(): bool
    {
        return $this->status === self::STATUS_PENDING_MENTOR;
    }

    public function memberCount(): int
    {
        return $this->members()->count() + ($this->alumni_id ? 1 : 0);
    }

    public function hasMember(User $user): bool
    {
        if ($this->alumni_id === $user->id) {
            return true;
        }

        return $this->members()->where('user_id', $user->id)->exists();
    }
}
