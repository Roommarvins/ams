<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMentorshipRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'alumni_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::in(['pending', 'accepted', 'declined', 'completed'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
