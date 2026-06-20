<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'venue',
        'event_date',
        'capacity',
        'flyer_path',
        'is_paid',
        'ticket_price',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_paid' => 'boolean',
            'ticket_price' => 'decimal:2',
        ];
    }

    public function isPaid(): bool
    {
        return $this->is_paid && $this->ticket_price !== null && (float) $this->ticket_price > 0;
    }

    public function isPast(): bool
    {
        return $this->event_date->isPast();
    }

    public function isUpcoming(): bool
    {
        return ! $this->isPast();
    }

    public function spotsRemaining(): ?int
    {
        if ($this->capacity === null) {
            return null;
        }

        return max(0, $this->capacity - $this->registeredCount());
    }

    public function capacityFillPercent(): ?int
    {
        if ($this->capacity === null || $this->capacity <= 0) {
            return null;
        }

        return min(100, (int) round(($this->registeredCount() / $this->capacity) * 100));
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
        $text = strtolower($this->title.' '.$this->description);

        if (str_contains($text, 'workshop')
            || str_contains($text, 'hackathon')
            || str_contains($text, 'seminar')
            || str_contains($text, 'open day')
            || str_contains($text, 'exhibition')
            || str_contains($text, 'showcase')) {
            return asset('images/illustrations/event-workshop.svg');
        }

        if (str_contains($text, 'gala')
            || str_contains($text, 'reunion')
            || str_contains($text, 'cultural')
            || str_contains($text, 'ceremony')
            || str_contains($text, 'night')
            || str_contains($text, 'homecoming')) {
            return asset('images/illustrations/event-gala.svg');
        }

        return asset('images/illustrations/event-default.svg');
    }

    public function formattedTicketPrice(): ?string
    {
        if (! $this->isPaid()) {
            return null;
        }

        return ($this->currency ?: 'GHS').' '.number_format((float) $this->ticket_price, 2);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()
            ->where('status', 'registered')
            ->where(function ($query) {
                $query->whereNull('payment_status')
                    ->orWhere('payment_status', 'completed');
            });
    }

    public function registeredCount(): int
    {
        if (array_key_exists('rsvp_count', $this->attributes)) {
            return (int) $this->attributes['rsvp_count'];
        }

        return $this->activeRegistrations()->count();
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->registeredCount() >= $this->capacity;
    }

    public function userIsRegistered(User $user): bool
    {
        return $this->activeRegistrations()->where('user_id', $user->id)->exists();
    }
}
