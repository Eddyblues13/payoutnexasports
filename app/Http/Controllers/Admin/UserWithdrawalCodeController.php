<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateWithdrawalCodesRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class UserWithdrawalCodeController extends Controller
{
    /**
     * Save or clear the user's VAT, BVT, and BOT withdrawal verification codes.
     */
    public function __invoke(UpdateWithdrawalCodesRequest $request, User $user): RedirectResponse
    {
        foreach (array_keys(User::WITHDRAWAL_CODES) as $field) {
            $user->{$field} = $request->validated($field);
        }

        $user->save();

        return redirect()
            ->route('admin.users.show', $user)
            ->with('status', 'Withdrawal codes updated.');
    }
}
