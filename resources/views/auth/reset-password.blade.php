<x-auth-neomorph-layout title="Reset Password">
    <h2>Set new password</h2>
    <p class="subtitle">Choose a strong password for your HTU AMS account.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-form-group">
            <label for="email">{{ __('Email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                required
                autofocus
                autocomplete="username"
                class="@error('email') input-error @enderror"
            >
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="password">{{ __('Password') }}</label>
            <div class="auth-password-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="@error('password') input-error @enderror"
                >
                @include('partials.password-toggle')
            </div>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="password_confirmation">{{ __('Confirm Password') }}</label>
            <div class="auth-password-wrap">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                >
                @include('partials.password-toggle')
            </div>
        </div>

        <button type="submit" class="auth-submit">{{ __('Reset Password') }}</button>
    </form>
</x-auth-neomorph-layout>
