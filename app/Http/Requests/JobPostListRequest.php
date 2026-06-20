<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobPostListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isApproved() ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['nullable', Rule::in(['job', 'internship', 'volunteer', 'nss'])],
        ];
    }
}
