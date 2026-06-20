<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreManualDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAlumni() ?? false;
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999.99'],
            'purpose' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in(['bank', 'mobile_money'])],
            'payer_reference' => ['nullable', 'string', 'max:255'],
        ];
    }
}
