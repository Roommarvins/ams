<?php

namespace App\Http\Requests\Alumni;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAlumni() && $this->user()->isApproved();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
        ];
    }
}
