@auth
    @php($user = auth()->user())
    @php($profileUrl = $user->profileRoute())

    <li class="nav-item">
        @include('partials.notifications-dropdown', [
            'wrapperClass' => 'ams-user-menu',
            'buttonClass' => 'nav-link btn btn-link ams-notif-nav-btn',
        ])
    </li>
    <li class="nav-item dropdown ams-user-menu">
        <a
            class="nav-link dropdown-toggle ams-user-dropdown-toggle d-flex align-items-center gap-2"
            href="#"
            role="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            id="amsUserMenu"
        >
            <span class="ams-user-avatar" aria-hidden="true">
                @if($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="" class="ams-avatar-photo ams-avatar-initials--sm" width="32" height="32">
                @else
                    {{ $user->initials() }}
                @endif
            </span>
            <span class="d-none d-sm-inline">{{ $user->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end ams-user-dropdown" aria-labelledby="amsUserMenu">
            <li class="dropdown-header">
                <span class="d-block fw-semibold text-truncate">{{ $user->name }}</span>
                <span class="d-block small text-muted text-truncate">{{ $user->email }}</span>
            </li>
            @if($profileUrl)
                <li><a class="dropdown-item d-flex align-items-center" href="{{ $profileUrl }}">@include('partials.lucide-icon', ['name' => 'user', 'size' => 16])Profile</a></li>
                <li><hr class="dropdown-divider"></li>
            @endif
            <li>
                @include('partials.logout-form', ['asDropdownItem' => true])
            </li>
        </ul>
    </li>
@else
    <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('login') }}">@include('partials.lucide-icon', ['name' => 'log-in', 'size' => 17])Login</a></li>
    <li class="nav-item"><a class="nav-link d-inline-flex align-items-center" href="{{ route('register') }}">@include('partials.lucide-icon', ['name' => 'user-plus', 'size' => 17])Register</a></li>
@endauth
