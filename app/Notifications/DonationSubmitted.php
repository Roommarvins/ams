<?php

namespace App\Notifications;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Donation $donation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $donation = $this->donation;

        $message = (new MailMessage)
            ->subject('Donation Received — '.$donation->receipt_number)
            ->greeting('Thank you, '.$notifiable->name.'!')
            ->line('Your donation has been recorded on the HTU Alumni Management System.')
            ->line('Receipt number: '.$donation->receipt_number)
            ->line('Amount: GHS '.number_format((float) $donation->amount, 2))
            ->line('Purpose: '.$donation->purpose);

        if ($donation->isOnline()) {
            $message->line('Payment channel: '.$donation->collectionChannelLabel())
                ->line('Payment method: '.$donation->paymentMethodLabel());

            if ($donation->paymentGatewayLabel()) {
                $message->line('Gateway: '.$donation->paymentGatewayLabel());
            }

            $message->line('Paystack reference: '.($donation->paystack_reference ?? 'N/A'))
                ->line('Gateway transaction ID: '.($donation->gateway_reference ?? 'N/A'));
        } else {
            $message->line('An administrator will follow up if a formal receipt is required.');
        }

        return $message;
    }
}
