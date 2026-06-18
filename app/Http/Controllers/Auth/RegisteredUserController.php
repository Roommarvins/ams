<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use App\Notifications\WelcomeRegistration;
use App\Services\AlumniProfileService;
use App\Services\GraduateVerificationService;
use App\Services\StudentVerificationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(
        RegisterUserRequest $request,
        GraduateVerificationService $verificationService,
        StudentVerificationService $studentVerificationService,
        AlumniProfileService $alumniProfileService,
    ): RedirectResponse {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $htuIndex = null;

        if ($validated['role'] === 'student') {
            $htuIndex = $studentVerificationService->extractIndexFromEmail($validated['email']);
        } else {
            $htuIndex = $validated['htu_index_number'] ?? null;
        }

        $user->forceFill([
            'role' => $validated['role'],
            'status' => 'pending',
            'htu_index_number' => $htuIndex,
        ])->save();

        if ($validated['role'] === 'student') {
            session()->flash(
                'success',
                'Please verify your HTU student email. Your account will be activated automatically after verification.'
            );
        } elseif ($validated['role'] === 'alumni' && $htuIndex) {
            $verification = $verificationService->verifyAndMaybeApprove($user, $htuIndex, $validated['name']);

            if ($verification['approved']) {
                $profile = $user->alumniProfile()->create([]);
                $alumniProfileService->fillProgrammeIfEmpty($user, $profile);

                session()->flash(
                    'success',
                    'Your alumni record was verified. Please verify your email.'
                );
            } elseif ($verification['reason'] === 'name_mismatch') {
                session()->flash(
                    'warning',
                    'Your HTU index was found, but your full name did not match our graduation records. Enter all name parts as on the official list. An administrator will review your registration.'
                );
            }
        }

        event(new Registered($user));

        $user->notify(new WelcomeRegistration);

        Auth::login($user);

        return redirect($user->homeRoute());
    }
}
