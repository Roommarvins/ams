<x-auth-card-layout title="Register">
    <h1>Create account</h1>
    <p class="subtitle">Alumni &amp; Student Portal</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-form-group">
            <label for="name">@include('partials.lucide-icon', ['name' => 'user', 'size' => 16]){{ __('Full Name') }}</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
                autofocus
                autocomplete="name"
                class="@error('name') input-error @enderror"
            >
            @error('name')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="email">@include('partials.lucide-icon', ['name' => 'mail', 'size' => 16]){{ __('Email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                required
                autocomplete="username"
                class="@error('email') input-error @enderror"
            >
            <div class="form-text small text-muted" id="email-help" style="display: none;">
                Use your official HTU student email: <strong>index@htu.edu.gh</strong> (e.g. 0325060001@htu.edu.gh).
            </div>
            @error('email')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-form-group">
            <label for="role">{{ __('I am a') }}</label>
            <select id="role" name="role" required class="@error('role') input-error @enderror">
                <option value="" disabled @selected(!old('role'))>{{ __('Select role') }}</option>
                <option value="student" @selected(old('role') === 'student')>{{ __('Student') }}</option>
                <option value="alumni" @selected(old('role') === 'alumni')>{{ __('Alumni') }}</option>
            </select>
            @error('role')
                <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-form-group" id="htu-index-group" style="display: none;">
            <label for="htu_index_number">{{ __('HTU Index Number') }}</label>
            <input
                type="text"
                id="htu_index_number"
                name="htu_index_number"
                value="{{ old('htu_index_number') }}"
                placeholder="e.g. 0322200017"
                maxlength="20"
                autocomplete="off"
                class="@error('htu_index_number') input-error @enderror"
            >
            <div class="form-text small text-muted">Your student ID from the HTU graduation list.</div>
            @error('htu_index_number')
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
                    placeholder="••••••••"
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
            <label for="password_confirmation">@include('partials.lucide-icon', ['name' => 'lock-keyhole', 'size' => 16]){{ __('Confirm Password') }}</label>
            <div class="auth-password-wrap">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="••••••••"
                    required
                    autocomplete="new-password"
                >
                @include('partials.password-toggle')
            </div>
        </div>

        <button type="submit" class="auth-submit d-inline-flex align-items-center justify-content-center gap-2">@include('partials.lucide-icon', ['name' => 'user-plus', 'size' => 18]){{ __('Register') }}</button>
    </form>

    <div class="options">
        <a href="{{ route('login') }}">{{ __('Already registered? Log in') }}</a>
    </div>

    <p class="footer-text" id="register-footer-note">Your account will be reviewed by an administrator before access is granted.</p>

    <script>
        (function () {
            const roleSelect = document.getElementById('role');
            const indexGroup = document.getElementById('htu-index-group');
            const indexInput = document.getElementById('htu_index_number');
            const emailInput = document.getElementById('email');
            const emailHelp = document.getElementById('email-help');
            const footerNote = document.getElementById('register-footer-note');

            function toggleHtuIndex() {
                const isAlumni = roleSelect.value === 'alumni';
                const isStudent = roleSelect.value === 'student';
                indexGroup.style.display = isAlumni ? '' : 'none';
                indexInput.required = isAlumni;
                if (!isAlumni) {
                    indexInput.value = '';
                }
                if (emailHelp) {
                    emailHelp.style.display = isStudent ? '' : 'none';
                }
                if (emailInput) {
                    emailInput.placeholder = isStudent
                        ? 'e.g. 0325060001@htu.edu.gh'
                        : 'Enter your email address';
                }
                footerNote.textContent = isStudent
                    ? 'Verify your HTU student email after registering. Your account will be activated automatically once verified.'
                    : isAlumni
                        ? 'Alumni are auto-approved when your HTU index and full name match our graduation records; otherwise an administrator will review your registration.'
                        : 'Your account will be reviewed by an administrator before access is granted.';
            }

            roleSelect.addEventListener('change', toggleHtuIndex);
            toggleHtuIndex();
        })();
    </script>
</x-auth-card-layout>
