<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'avatar_path',
        'password',
        'htu_index_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAlumni(): bool
    {
        return $this->role === 'alumni';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function homeRoute(): string
    {
        if (! $this->hasVerifiedEmail()) {
            return route('verification.notice');
        }

        if (! $this->isApproved()) {
            return route('awaiting-approval');
        }

        return match (true) {
            $this->isAdmin() => route('admin.dashboard'),
            $this->isAlumni() => route('alumni.dashboard'),
            default => route('student.dashboard'),
        };
    }

    public function profileRoute(): ?string
    {
        if (! $this->hasVerifiedEmail() || ! $this->isApproved()) {
            return null;
        }

        return match (true) {
            $this->isAdmin() => route('profile.edit'),
            $this->isAlumni() => route('alumni.profile.edit'),
            $this->isStudent() => route('student.profile.edit'),
            default => null,
        };
    }

    public function scopeApprovedAlumni($query)
    {
        return $query->where('role', 'alumni')->where('status', 'approved');
    }

    public function alumniProfile(): HasOne
    {
        return $this->hasOne(AlumniProfile::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    public function eventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function jobPosts(): HasMany
    {
        return $this->hasMany(JobPost::class);
    }

    public function mentorshipRequestsAsStudent(): HasMany
    {
        return $this->hasMany(MentorshipRequest::class, 'student_id');
    }

    public function mentorshipRequestsAsAlumni(): HasMany
    {
        return $this->hasMany(MentorshipRequest::class, 'alumni_id');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function unreadMessageCount(): int
    {
        return app(\App\Services\ConversationService::class)->unreadCount($this);
    }

    public function mentorshipGroupsAsMentor(): HasMany
    {
        return $this->hasMany(MentorshipGroup::class, 'alumni_id');
    }

    public function mentorshipGroupMemberships(): HasMany
    {
        return $this->hasMany(MentorshipGroupMember::class);
    }

    public function announcementSubmissions(): HasMany
    {
        return $this->hasMany(AnnouncementSubmission::class);
    }

    public function announcementLikes(): HasMany
    {
        return $this->hasMany(AnnouncementLike::class);
    }

    public function announcementComments(): HasMany
    {
        return $this->hasMany(AnnouncementComment::class);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1).substr($parts[count($parts) - 1], 0, 1));
        }

        return strtoupper(substr($this->name, 0, 2));
    }

    public function avatarUrl(): ?string
    {
        $this->loadMissing(['alumniProfile', 'studentProfile']);

        $path = match (true) {
            $this->isAlumni() => $this->alumniProfile?->avatar_path,
            $this->isStudent() => $this->studentProfile?->avatar_path,
            default => $this->avatar_path,
        };

        if ($path) {
            return Storage::disk('public')->url($path);
        }

        $demoMap = [
            'francis.gagnaglo@htu.edu.gh' => 'images/alumni/francis-gagnaglo.jpg',
            'kwadwo.sheldon@htu.edu.gh' => 'images/alumni/kwadwo-sheldon.jpg',
        ];

        if (isset($demoMap[$this->email])) {
            return asset($demoMap[$this->email]);
        }

        return null;
    }

    /**
     * @return \Illuminate\Support\Collection<int, int>
     */
    public function knownConnectionUserIds(): \Illuminate\Support\Collection
    {
        $ids = collect();

        $mentorshipPartnerIds = MentorshipRequest::query()
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('student_id', $this->id)
                    ->orWhere('alumni_id', $this->id);
            })
            ->get(['student_id', 'alumni_id'])
            ->flatMap(fn (MentorshipRequest $request) => [$request->student_id, $request->alumni_id])
            ->filter(fn ($id) => $id !== $this->id);

        $ids = $ids->merge($mentorshipPartnerIds);

        $groupIds = MentorshipGroupMember::query()
            ->where('user_id', $this->id)
            ->pluck('mentorship_group_id');

        if ($groupIds->isNotEmpty()) {
            $ids = $ids->merge(
                MentorshipGroupMember::query()
                    ->whereIn('mentorship_group_id', $groupIds)
                    ->where('user_id', '!=', $this->id)
                    ->pluck('user_id')
            );

            $ids = $ids->merge(
                MentorshipGroup::query()
                    ->whereIn('id', $groupIds)
                    ->whereNotNull('alumni_id')
                    ->where('alumni_id', '!=', $this->id)
                    ->pluck('alumni_id')
            );
        }

        $mentorGroupIds = MentorshipGroup::query()
            ->where('alumni_id', $this->id)
            ->pluck('id');

        if ($mentorGroupIds->isNotEmpty()) {
            $ids = $ids->merge(
                MentorshipGroupMember::query()
                    ->whereIn('mentorship_group_id', $mentorGroupIds)
                    ->where('user_id', '!=', $this->id)
                    ->pluck('user_id')
            );
        }

        $conversationIds = ConversationParticipant::query()
            ->where('user_id', $this->id)
            ->pluck('conversation_id');

        if ($conversationIds->isNotEmpty()) {
            $ids = $ids->merge(
                ConversationParticipant::query()
                    ->whereIn('conversation_id', $conversationIds)
                    ->where('user_id', '!=', $this->id)
                    ->pluck('user_id')
            );
        }

        $department = match (true) {
            $this->isAlumni() => $this->alumniProfile?->department,
            $this->isStudent() => $this->studentProfile?->department,
            default => null,
        };

        if ($department) {
            $ids = $ids->merge(
                User::approvedAlumni()
                    ->where('id', '!=', $this->id)
                    ->whereHas('alumniProfile', fn ($query) => $query->where('department', $department))
                    ->pluck('id')
            );
        }

        return $ids->unique()->values();
    }

    /**
     * @param  list<string>  $firstNames
     */
    public static function formatKnownLikerSummary(array $firstNames): ?string
    {
        $names = array_values(array_filter($firstNames));

        if ($names === []) {
            return null;
        }

        if (count($names) === 1) {
            return $names[0].' liked this';
        }

        if (count($names) === 2) {
            return $names[0].' and '.$names[1].' liked this';
        }

        $others = count($names) - 2;

        return $names[0].', '.$names[1].', and '.$others.' '.str('other')->plural($others).' liked this';
    }
}
