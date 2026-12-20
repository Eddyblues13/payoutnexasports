<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Number;

class DepositSubmitted extends Notification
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
     * Build the confirmation email for a submitted deposit.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $amount = Number::currency($this->transaction->amount_in_cents / 100);
        $method = $this->transaction->method;
        $appName = config('app.name', 'PayoutNexaSports');

        $mail = (new MailMessage)
            ->subject("Deposit request received — {$amount}")
            ->greeting("Hello {$notifiable->name},")
            ->line($method
                ? "We received your deposit request of {$amount} via {$method}."
                : "We received your deposit request of {$amount}.");

        if ($this->transaction->reference) {
            $mail->line("Payment reference: {$this->transaction->reference}");
        }

        return $mail
            ->line('Our team is reviewing your submission and will notify you once the funds are credited to your balance.')
            ->action('View wallet', route('wallet'))
            ->line("Thank you for using {$appName}.");
    }
}
