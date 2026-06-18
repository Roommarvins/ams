<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        $profile = $user->studentProfile ?? $user->studentProfile()->create([]);

        return view('student.profile.edit', compact('profile'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $profile = $user->studentProfile ?? $user->studentProfile()->create([]);
        $profile->update($request->validated());

        return redirect()->route('student.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
