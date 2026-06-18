<x-auth-neomorph-layout title="Forgot Password">
    <h2>Reset Password</h2>
    <p class="subtitle">Enter your email and we'll send you a reset link</p>

    <p class="text-muted small mb-3">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    @if(session('status'))
        <div class="auth-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-form-group">
            <label for="email">{{ __('Email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                required
                autofocus
                class="@error('email') input-error @enderror"
            >
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="auth-submit">{{ __('Email Password Reset Link') }}</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('login') }}">{{ __('Back to Login') }}</a>
    </div>
</x-auth-neomorph-layout>
