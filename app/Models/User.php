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
        if ($this->isAlumni() && $this->relationLoaded('alumniProfile') === false) {
            $this->loadMissing('alumniProfile');
        }

        if ($this->alumniProfile?->avatar_path) {
            return Storage::disk('public')->url($this->alumniProfile->avatar_path);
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
}
