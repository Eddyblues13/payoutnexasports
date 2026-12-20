<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AccountController extends Controller
{
    /**
     * Show the signed-in admin's account settings.
     */
    public function edit(Request $request): View
    {
        return view('admin.account.edit', [
            'admin' => $request->user('admin'),
        ]);
    }

    /**
     * Update the signed-in admin's details, and their password when a new one is given.
     */
    public function update(UpdateAccountRequest $request): RedirectResponse
    {
        $admin = $request->user('admin');

        $admin->fill($request->safe()->only(['name', 'email']));

        if ($request->filled('password')) {
            $admin->password = $request->validated('password');
        }

        $admin->save();

        return redirect()->route('admin.account.edit')->with('status', 'Your account was updated.');
    }

    /**
     * Send a test email to confirm the configured outgoing mail settings work.
     */
    public function sendTestEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_email' => ['required', 'string', 'email'],
        ]);

        $appName = config('app.name', 'PayoutNexaSports');
        $recipient = $validated['recipient_email'];

        try {
            Mail::raw(
                "This is a test email from {$appName} confirming that outgoing SMTP delivery is configured correctly.",
                function (Message $message) use ($recipient, $appName): void {
                    $message->to($recipient)->subject("{$appName} — Outgoing mail test");
                },
            );
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return back()->with('error', 'Outgoing mail failed: '.$exception->getMessage());
        }

        return back()->with('status', "Test email sent to {$recipient}.");
    }
}
