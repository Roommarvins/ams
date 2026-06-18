<?php

namespace App\Http\Controllers;

use App\Http\Requests\Alumni\UpdateProfileRequest;
use App\Services\AlumniProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlumniProfileController extends Controller
{
    public function __construct(
        private AlumniProfileService $alumniProfileService
    ) {}

    public function edit(): View
    {
        $user = auth()->user();
        $profile = $user->alumniProfile ?? $user->alumniProfile()->create([]);
        $this->alumniProfileService->fillProgrammeIfEmpty($user, $profile);
        $profile->refresh();

        return view('alumni.profile.edit', compact('profile'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = auth()->user();
        $profile = $user->alumniProfile ?? $user->alumniProfile()->create([]);
        $data = $request->safe()->except('avatar');

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path) {
                Storage::disk('public')->delete($profile->avatar_path);
            }

            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $profile->update($data);
        $this->alumniProfileService->fillProgrammeIfEmpty($user, $profile);

        return redirect()->route('alumni.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
