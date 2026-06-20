<?php

namespace App\Http\Controllers;

use App\Http\Requests\Student\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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
        $data = $request->safe()->except('avatar');

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path) {
                Storage::disk('public')->delete($profile->avatar_path);
            }

            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $profile->update($data);

        return redirect()->route('student.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
