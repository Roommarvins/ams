<?php

namespace App\Notifications;

use App\Models\AnnouncementSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AnnouncementSubmissionReviewed extends Notification
{
    use Queueable;

    public function __construct(
        public AnnouncementSubmission $submission,
        public bool $approved,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        if ($this->approved) {
            return (new MailMessage)
                ->subject('Your announcement was approved')
                ->greeting('Hello '.$notifiable->name.'!')
                ->line('Your announcement submission "'.$this->submission->title.'" has been approved and published.')
                ->action('View announcements', route('announcements.index'));
        }

        return (new MailMessage)
            ->subject('Your announcement was not approved')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Your announcement submission "'.$this->submission->title.'" was not approved.')
            ->when($this->submission->rejection_reason, fn ($mail) => $mail->line('Reason: '.$this->submission->rejection_reason))
            ->action('My submissions', route('alumni.announcement-submissions.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->approved
                ? 'Announcement approved'
                : 'Announcement rejected',
            'body' => $this->submission->title,
            'url' => $this->approved
                ? route('announcements.index')
                : route('alumni.announcement-submissions.index'),
        ];
    }
}
