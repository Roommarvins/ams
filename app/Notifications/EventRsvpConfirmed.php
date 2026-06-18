<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class EventRsvpConfirmed extends Notification
{
    public function __construct(public Event $event)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->event;
        $appName = config('app.name', 'HTU AMS');

        $message = (new MailMessage)
            ->subject('RSVP Confirmed — '.$event->title)
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Your attendance has been confirmed for the following event on '.$appName.'.')
            ->line('Event: '.$event->title)
            ->line('Date & time: '.$event->event_date->format('l, F j, Y \a\t g:i A'));

        if ($event->venue) {
            $message->line('Venue: '.$event->venue);
        }

        if ($event->description) {
            $message->line(Str::limit($event->description, 200));
        }

        return $message
            ->action('View Event Details', route('events.show', $event))
            ->line('We look forward to seeing you!');
    }
}
