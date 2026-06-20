<?php

namespace App\Http\Requests\Admin;

use App\Models\Donation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DonationListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'payment_method' => ['nullable', Rule::in(Donation::PAYMENT_METHODS)],
            'collection_channel' => ['nullable', Rule::in(Donation::COLLECTION_CHANNELS)],
            'payment_status' => ['nullable', Rule::in(['completed', 'pending', 'failed', 'all'])],
        ];
    }
}
