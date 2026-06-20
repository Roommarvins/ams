<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $donation = $this->route('donation');

        return $this->user()?->can('confirm', $donation) ?? false;
    }

    public function rules(): array
    {
        return [];
    }
}
