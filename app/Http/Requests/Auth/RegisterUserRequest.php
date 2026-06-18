<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Rules\HtuStudentEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:'.User::class,
                Rule::when($this->input('role') === 'student', [new HtuStudentEmail]),
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:alumni,student'],
            'htu_index_number' => [
                'nullable',
                'required_if:role,alumni',
                'string',
                'max:20',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'htu_index_number.required_if' => 'HTU Index Number is required for alumni registration.',
        ];
    }
}
