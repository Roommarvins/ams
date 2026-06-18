<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;

class InitializePaystackDonationRequest extends FormRequest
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
        ];
    }
}
