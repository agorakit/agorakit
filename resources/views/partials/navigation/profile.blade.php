  <!-- User profile -->
  @auth
      <div class="nav-item menu-end">
          <a aria-expanded="false" class="nav-link" data-bs-toggle="menu" href="#" role="button">
              <i class="fas fa-user-circle d-inline sm:d-none"></i> <span class="sm:d-inline d-none">{{ trans('Profile') }}</span>
          </a>

          <div class="menu menu-end" role="menu">
              <a class="menu-item" href="{{ route('users.show', Auth::user()) }}"><i class="fa fa-btn fa-user me-2"></i>
                  {{ trans('Profile') }}</a>
              <a class="menu-item" href="{{ route('users.edit', Auth::user()) }}"><i class="fa fa-btn fa-user-edit me-2"></i>
                  {{ trans('Edit my profile') }}</a>

              <a class="menu-item" href="{{ url('/logout') }}"
                  onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                  <i class="fa fa-btn fa-sign-out me-2"></i> {{ trans('Logout') }}
              </a>

              <form action="{{ url('/logout') }}" id="logout-form" method="POST" style="display: none;">
                  @csrf
                  @honeypot
              </form>

          </div>

      </div>
  @endauth
