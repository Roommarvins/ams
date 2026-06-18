<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMentorshipGroupRequest extends FormRequest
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
            'field_of_interest' => ['required', 'string', 'max:255'],
            'max_students' => ['nullable', 'integer', 'min:1', 'max:100'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', Rule::in(['draft', 'pending_mentor', 'active', 'completed', 'cancelled'])],
        ];
    }
}
