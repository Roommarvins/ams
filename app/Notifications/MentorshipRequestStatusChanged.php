<?php

namespace App\Notifications;

use App\Models\MentorshipRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MentorshipRequestStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public MentorshipRequest $mentorshipRequest,
        public string $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Mentorship request '.$this->status)
            ->line('Your mentorship request status is now: '.$this->status);
    }

    public function toArray(object $notifiable): array
    {
        $mentorName = $this->mentorshipRequest->alumni?->name ?? 'your mentor';

        return [
            'title' => 'Mentorship '.$this->status,
            'body' => match ($this->status) {
                'accepted' => $mentorName.' accepted your mentorship request.',
                'declined' => $mentorName.' declined your mentorship request.',
                default => 'Your mentorship request was updated.',
            },
            'url' => $notifiable->isStudent()
                ? route('student.mentorship.index')
                : route('alumni.mentorship.index'),
        ];
    }
}
