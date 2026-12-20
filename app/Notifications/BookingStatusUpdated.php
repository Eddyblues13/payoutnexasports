<?php

namespace App\Notifications;

use App\BookingStatus;
use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Booking $booking) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Build the email notification for the member.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $scheduledFor = $this->booking->scheduled_for->format('M j, Y \a\t g:i A T');
        $outcome = $this->booking->status === BookingStatus::Confirmed ? 'confirmed' : 'cancelled';
        $appName = config('app.name', 'PayoutNexaSports');

        return (new MailMessage)
            ->subject("Your {$appName} booking was {$outcome}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your booking scheduled for {$scheduledFor} was {$outcome}.")
            ->action('View bookings', route('bookings'))
            ->line("Thank you for using {$appName}.");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array{message: string, url: string}
     */
    public function toArray(object $notifiable): array
    {
        $scheduledFor = $this->booking->scheduled_for->format('M j, Y \a\t g:i A T');
        $outcome = $this->booking->status === BookingStatus::Confirmed ? 'confirmed' : 'cancelled';

        return [
            'message' => "Your booking for {$scheduledFor} was {$outcome}.",
            'url' => route('bookings'),
        ];
    }
}
