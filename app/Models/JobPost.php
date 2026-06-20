<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class JobPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'company',
        'type',
        'description',
        'flyer_path',
        'requirements',
        'application_email',
        'application_url',
        'application_instructions',
        'contact_name',
        'contact_phone',
        'location',
        'target_department',
        'target_program',
        'deadline',
        'status',
    ];

    public function isRecommendedFor(?string $department, ?string $program): bool
    {
        if ($department && $this->target_department && strcasecmp($this->target_department, $department) === 0) {
            return true;
        }

        if ($program && $this->target_program && strcasecmp($this->target_program, $program) === 0) {
            return true;
        }

        return false;
    }

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function typeOptions(): array
    {
        return [
            'job' => 'Job',
            'internship' => 'Internship',
            'volunteer' => 'Volunteer',
            'nss' => 'NSS',
        ];
    }

    public function typeLabel(): string
    {
        return self::typeOptions()[$this->type] ?? ucfirst($this->type);
    }

    public function flyerUrl(): ?string
    {
        if (! $this->flyer_path) {
            return null;
        }

        return Storage::disk('public')->url($this->flyer_path);
    }

    public function placeholderIllustration(): string
    {
        return match ($this->type) {
            'internship' => asset('images/illustrations/mentorship-handshake.svg'),
            'volunteer' => asset('images/illustrations/hero-community.svg'),
            'nss' => asset('images/illustrations/event-workshop.svg'),
            default => asset('images/illustrations/hero-community.svg'),
        };
    }

    public function normalizedPhone(): ?string
    {
        if (! $this->contact_phone) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->contact_phone);

        if (preg_match('/^0\d{9}$/', $digits)) {
            return '233'.substr($digits, 1);
        }

        if (preg_match('/^233\d{9}$/', $digits)) {
            return $digits;
        }

        return $digits !== '' ? $digits : null;
    }

    public function telUrl(): ?string
    {
        $phone = $this->normalizedPhone();

        return $phone ? 'tel:+'.$phone : null;
    }

    public function whatsappUrl(?string $prefillMessage = null): ?string
    {
        $phone = $this->normalizedPhone();

        if (! $phone) {
            return null;
        }

        $url = 'https://wa.me/'.$phone;

        if ($prefillMessage !== null && $prefillMessage !== '') {
            $url .= '?text='.rawurlencode($prefillMessage);
        }

        return $url;
    }

    public function mailtoApplyUrl(): ?string
    {
        if (! $this->application_email) {
            return null;
        }

        $subject = rawurlencode('Application: '.$this->title);
        $body = rawurlencode("Hello,\n\nI am writing to apply for the {$this->title} position at {$this->company}.\n\n");

        return 'mailto:'.$this->application_email.'?subject='.$subject.'&body='.$body;
    }

    public function hasApplyAction(): bool
    {
        return (bool) ($this->application_url || $this->application_email);
    }

    public function applyViaUrl(): bool
    {
        return (bool) $this->application_url;
    }

    public function applyUrl(): ?string
    {
        if ($this->application_url) {
            return $this->application_url;
        }

        return $this->mailtoApplyUrl();
    }
}
