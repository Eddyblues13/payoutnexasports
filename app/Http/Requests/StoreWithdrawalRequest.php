<?php

namespace App\Http\Requests;

use App\Models\User;
use App\PayoutMethod;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWithdrawalRequest extends FormRequest
{
    /**
     * The smallest amount, in dollars, that can be withdrawn.
     */
    public const MIN_AMOUNT = 1;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * The available balance is checked when the withdrawal is created, under a lock,
     * because it can change between validation and saving.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'method' => ['required', Rule::enum(PayoutMethod::class)],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:'.self::MIN_AMOUNT],
            'destination' => ['required', 'string', 'max:255', $this->destinationSuitsMethod(...)],
        ];

        foreach (User::WITHDRAWAL_CODES as $field => $label) {
            $rules[$field] = ['required', 'string', 'max:100', $this->matchesConfiguredCode($label)];
        }

        return $rules;
    }

    /**
     * Get human-readable labels for the withdrawal code attributes.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return User::WITHDRAWAL_CODES;
    }

    /**
     * Get the payout method the user chose, when it is a valid one.
     */
    public function payoutMethod(): ?PayoutMethod
    {
        return $this->enum('method', PayoutMethod::class);
    }

    /**
     * Get the validated amount in cents.
     */
    public function amountInCents(): int
    {
        return (int) round((float) $this->validated('amount') * 100);
    }

    /**
     * Fail when the destination is not valid for the chosen payout method.
     */
    private function destinationSuitsMethod(string $attribute, mixed $value, Closure $fail): void
    {
        $method = $this->payoutMethod();

        if ($method !== null && is_string($value) && ! $method->isValidDestination($value)) {
            $fail($method->destinationInstructions());
        }
    }

    /**
     * Verify that the submitted withdrawal code matches the value assigned to the user.
     */
    private function matchesConfiguredCode(string $label): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($label): void {
            $user = $this->user();

            if (! $user?->hasWithdrawalCodes()) {
                // Report missing account setup once on the first code field instead of repeating on all three.
                if ($attribute === 'vat_code') {
                    $fail('Withdrawal verification codes have not been assigned to your account yet. Contact support for your VAT, BVT, and BOT codes.');
                }

                return;
            }

            if (! is_string($value) || ! $user->matchesWithdrawalCode($attribute, $value)) {
                $fail("The {$label} you entered is invalid.");
            }
        };
    }
}
