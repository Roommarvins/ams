<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $donation = $this->route('donation');

        if ($donation instanceof \App\Models\Donation && $donation->isOnline()) {
            return [
                'purpose' => ['required', 'string', 'max:255'],
                'reference' => ['nullable', 'string', 'max:255'],
                'donated_at' => ['required', 'date'],
            ];
        }

        return [
            'user_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'purpose' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in(['cash', 'bank', 'mobile_money'])],
            'reference' => ['nullable', 'string', 'max:255'],
            'donated_at' => ['required', 'date'],
        ];
    }
}
