<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeMember extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the welcome email for a newly registered member.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $appName = config('app.name', 'PayoutNexaSports');

        return (new MailMessage)
            ->subject("Welcome to {$appName}")
            ->greeting("Welcome, {$notifiable->name}!")
            ->line("Your {$appName} account is active. You can track your wallet balance, request payouts via Cash App, Zelle, PayPal, or Crypto, and monitor every transaction in real time.")
            ->action('Open dashboard', route('dashboard'))
            ->line("Thank you for joining {$appName}.");
    }
}
