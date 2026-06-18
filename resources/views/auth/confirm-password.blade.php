<x-auth-neomorph-layout title="Confirm Password">
    <h2>Confirm password</h2>
    <p class="subtitle">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="auth-form-group">
            <label for="password">{{ __('Password') }}</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
                class="@error('password') input-error @enderror"
            >
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="auth-submit">{{ __('Confirm') }}</button>
    </form>

    <div class="mt-4 pt-3 border-top text-center">
        @include('partials.logout-form', ['buttonClass' => 'ams-btn-logout'])
    </div>
</x-auth-neomorph-layout>
