<x-auth-neomorph-layout title="Verify Email">
    <h2>Verify your email</h2>
    @if (auth()->user()?->isStudent())
        <p class="subtitle">{{ __('Thanks for signing up! Please verify your HTU student email by clicking the link we sent you. Once verified, your account will be activated automatically.') }}</p>
    @else
        <p class="subtitle">{{ __('Thanks for signing up! Please verify your email address by clicking the link we sent you. After verification, your account will await administrator approval before you can access the portal.') }}</p>
    @endif

    @if (session('status') == 'verification-link-sent')
        <div class="auth-status">{{ __('A new verification link has been sent to the email address you provided during registration.') }}</div>
    @endif

    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between mt-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="auth-submit" style="width: auto; padding-left: 1.5rem; padding-right: 1.5rem;">{{ __('Resend Verification Email') }}</button>
        </form>

        @include('partials.logout-form')
    </div>
</x-auth-neomorph-layout>
