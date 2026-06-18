<x-auth-neomorph-layout title="Login">
    <h2>Sign in</h2>
    <p class="subtitle">Alumni &amp; Student Portal</p>

    @if(session('status'))
        <div class="auth-status auth-status-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-form-group">
            <label for="email">@include('partials.lucide-icon', ['name' => 'mail', 'size' => 16]){{ __('Email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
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
            <label for="password">@include('partials.lucide-icon', ['name' => 'lock', 'size' => 16]){{ __('Password') }}</label>
            <div class="auth-password-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                    class="@error('password') input-error @enderror"
                >
                @include('partials.password-toggle')
            </div>
            @error('password')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-remember">
            <label for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>
        </div>

        <button type="submit" class="auth-submit d-inline-flex align-items-center justify-content-center gap-2">@include('partials.lucide-icon', ['name' => 'log-in', 'size' => 18]){{ __('Log in') }}</button>
    </form>

    <div class="auth-links">
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
        @endif
        @if(Route::has('register'))
            <a href="{{ route('register') }}">{{ __('Sign Up') }}</a>
        @endif
    </div>
</x-auth-neomorph-layout>
