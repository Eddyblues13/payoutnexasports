<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWithdrawalCodesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Only signed-in admins reach this request, through the admin middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [];

        foreach (array_keys(User::WITHDRAWAL_CODES) as $field) {
            $rules[$field] = ['nullable', 'string', 'max:100'];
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
}
