<?php

namespace Tests\Feature\Notifications;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\DepositAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\AccountFunded;
use App\Notifications\BookingStatusUpdated;
use App\Notifications\DepositSubmitted;
use App\Notifications\TransactionStatusUpdated;
use App\Notifications\WelcomeMember;
use App\Notifications\WithdrawalSubmitted;
use App\PayoutMethod;
use App\Support\Notifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class EmailNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_welcome_email(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'jane@example.com')->sole();
        Notification::assertSentTo($user, WelcomeMember::class);
    }

    public function test_submitting_deposit_sends_confirmation_email(): void
    {
        Notification::fake();
        DepositAccount::factory()->create(['method' => PayoutMethod::CashApp]);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('deposit.store'), [
            'method' => 'cash_app',
            'amount' => '75.00',
            'reference' => 'TX-555',
        ])->assertRedirect(route('deposit'));

        Notification::assertSentTo(
            $user,
            DepositSubmitted::class,
            fn (DepositSubmitted $notification): bool => $notification->transaction->amount_in_cents === 7_500
                && $notification->transaction->reference === 'TX-555',
        );
    }

    public function test_submitting_withdrawal_sends_confirmation_email(): void
    {
        Notification::fake();
        $user = User::factory()->withWithdrawalCodes()->create();
        Transaction::factory()->for($user)->create(['amount_in_cents' => 20_000]);

        $this->actingAs($user)->post(route('withdraw.store'), [
            'method' => 'paypal',
            'destination' => 'jane@example.com',
            'amount' => '50.00',
            'vat_code' => 'VAT-1001',
            'bvt_code' => 'BVT-2002',
            'bot_code' => 'BOT-3003',
        ])->assertRedirect(route('withdraw'));

        Notification::assertSentTo(
            $user,
            WithdrawalSubmitted::class,
            fn (WithdrawalSubmitted $notification): bool => $notification->transaction->amount_in_cents === 5_000
                && $notification->transaction->destination === 'jane@example.com',
        );
    }

    public function test_account_booking_and_transaction_notifications_deliver_via_database_and_mail(): void
    {
        $user = User::factory()->create(['name' => 'Jane Doe']);
        $transaction = Transaction::factory()->for($user)->withdrawal('PayPal')->create([
            'amount_in_cents' => 12_500,
            'description' => 'Monthly payout',
        ]);
        $booking = Booking::factory()->for($user)->create([
            'status' => BookingStatus::Confirmed,
            'scheduled_for' => '2026-11-24 15:30:00',
        ]);

        $funded = new AccountFunded($transaction);
        $this->assertSame(['database', 'mail'], $funded->via($user));
        $this->assertSame('$125.00 added to your PayoutNexaSports balance', $funded->toMail($user)->subject);

        $txnUpdate = new TransactionStatusUpdated($transaction);
        $this->assertSame(['database', 'mail'], $txnUpdate->via($user));
        $this->assertSame('Payout approved — $125.00', $txnUpdate->toMail($user)->subject);

        $bookingUpdate = new BookingStatusUpdated($booking);
        $this->assertSame(['database', 'mail'], $bookingUpdate->via($user));
        $this->assertSame('Your PayoutNexaSports booking was confirmed', $bookingUpdate->toMail($user)->subject);
    }

    public function test_notifier_reports_mail_transport_failures_without_crashing(): void
    {
        $user = User::factory()->create();

        $failingNotification = new class extends BaseNotification
        {
            public function via(object $notifiable): array
            {
                return ['mail'];
            }

            public function toMail(object $notifiable): never
            {
                throw new TransportException('Connection timed out');
            }
        };

        Notifier::send($user, $failingNotification);

        $this->assertTrue(true);
    }

    public function test_password_reset_handles_mail_transport_failures_gracefully(): void
    {
        Password::shouldReceive('sendResetLink')
            ->once()
            ->andThrow(new TransportException('SMTP authentication failed'));

        $response = $this->from(route('password.request'))->post(route('password.email'), [
            'email' => 'jane@example.com',
        ]);

        $response->assertRedirect(route('password.request'));
        $response->assertSessionHasErrors('email');
    }
}
