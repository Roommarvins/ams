<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Rules\HtuStudentEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->route('user');

        return $user instanceof User && ($this->user()?->can('update', $user) ?? false);
    }

    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::when($this->input('role') === 'student', [new HtuStudentEmail]),
            ],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,alumni,student'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'htu_index_number' => [
                'nullable',
                'required_if:role,alumni',
                'string',
                'max:20',
                Rule::unique('users', 'htu_index_number')->ignore($user->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'company' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'programme' => ['nullable', 'string', 'max:255'],
            'graduation_year' => ['nullable', 'string', 'max:4'],
            'industry' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'student_department' => ['nullable', 'string', 'max:255'],
            'student_program' => ['nullable', 'string', 'max:255'],
            'student_level' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'htu_index_number.required_if' => 'HTU Index Number is required for alumni accounts.',
        ];
    }
}
