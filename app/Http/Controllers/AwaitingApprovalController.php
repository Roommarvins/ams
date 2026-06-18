<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AwaitingApprovalController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        $user = auth()->user();

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        if ($user->isRejected()) {
            return view('auth.account-rejected');
        }

        if ($user->isApproved()) {
            return redirect('/');
        }

        return view('auth.awaiting-approval');
    }
}
