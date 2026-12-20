<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Number;

class WithdrawalSubmitted extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Transaction $transaction) {}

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
     * Build the confirmation email for a requested payout.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $amount = Number::currency($this->transaction->amount_in_cents / 100);
        $method = $this->transaction->method;
        $appName = config('app.name', 'PayoutNexaSports');

        $mail = (new MailMessage)
            ->subject("Payout request received — {$amount}")
            ->greeting("Hello {$notifiable->name},")
            ->line($method
                ? "We received your withdrawal request of {$amount} to {$method}."
                : "We received your withdrawal request of {$amount}.");

        if ($this->transaction->destination) {
            $mail->line("Destination: {$this->transaction->destination}");
        }

        return $mail
            ->line('This amount has been reserved from your available balance while our team processes your payout.')
            ->action('View withdrawals', route('withdraw'))
            ->line("Thank you for using {$appName}.");
    }
}
