<?php

namespace App\Http\Requests\Student;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMentorshipRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    public function rules(): array
    {
        return [
            'alumni_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', 'alumni')
                    ->where('status', 'approved')),
            ],
            'field_of_interest' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'alumni_id.exists' => 'Please select an approved alumni mentor.',
        ];
    }

    public function validatedAlumni(): User
    {
        return User::approvedAlumni()->findOrFail($this->validated('alumni_id'));
    }
}

