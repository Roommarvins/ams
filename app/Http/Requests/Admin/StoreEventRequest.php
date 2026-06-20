<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['nullable', 'string', 'max:255'],
            'event_date' => ['required', 'date', 'after:now'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'flyer' => ['nullable', 'image', 'max:4096'],
            'is_paid' => ['sometimes', 'boolean'],
            'ticket_price' => [
                Rule::requiredIf(fn () => $this->boolean('is_paid')),
                'nullable',
                'numeric',
                'min:0.01',
                'max:999999.99',
            ],
            'currency' => ['nullable', 'string', 'size:3'],
        ];
    }
}
