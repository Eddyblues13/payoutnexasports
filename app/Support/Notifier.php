<?php

namespace App\Support;

use Illuminate\Notifications\Notification;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class Notifier
{
    /**
     * Deliver a notification without letting an unavailable mail transport break the request.
     */
    public static function send(object $notifiable, Notification $notification): void
    {
        try {
            $notifiable->notify($notification);
        } catch (TransportExceptionInterface $exception) {
            report($exception);
        }
    }
}
