<!-- User profile -->
@auth
    <details>
        <summary aria-haspopup="menu"> <i class="fas fa-user-circle d-inline d-sm-none"></i>{{ trans('Profile') }}</summary>
        <ul role="menu">
            <li><a class="dropdown-item" href="{{ route('users.show', Auth::user()) }}"><i class="fa fa-btn fa-user me-2"></i>
                    {{ trans('Profile') }}</a></li>
            <li><a class="dropdown-item" href="{{ route('users.edit', Auth::user()) }}"><i class="fa fa-btn fa-user-edit me-2"></i>
                    {{ trans('Edit my profile') }}</a></li>
            <li><a class="dropdown-item" href="{{ url('/logout') }}"
                    onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="fa fa-btn fa-sign-out  me-2"></i> {{ trans('Logout') }}
                </a>
                <form action="{{ url('/logout') }}" id="logout-form" method="POST" style="display: none;">
                    @csrf
                    @honeypot
                </form>
            </li>

        </ul>
    </details>

@endauth
