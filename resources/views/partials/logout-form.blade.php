@if(!empty($asDropdownItem))
    <form method="POST" action="{{ route('logout') }}" class="w-100 m-0">
        @csrf
        <button type="submit" class="dropdown-item text-danger ams-dropdown-logout d-flex align-items-center">
            @include('partials.lucide-icon', ['name' => 'log-out', 'size' => 16])
            {{ $label ?? __('Log Out') }}
        </button>
    </form>
@else
    <form method="POST" action="{{ route('logout') }}"@if(!empty($formClass)) class="{{ $formClass }}"@endif>
        @csrf
        <button type="submit" class="{{ $buttonClass ?? 'ams-btn-logout' }} d-inline-flex align-items-center">
            @include('partials.lucide-icon', ['name' => 'log-out', 'size' => 16])
            {{ $label ?? __('Log Out') }}
        </button>
    </form>
@endif
