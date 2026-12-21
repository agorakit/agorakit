<nav class="primary">

    <div class="logo">
        <a href="{{ route('index') }}">
            <img alt="" height="40" src="{{ route('icon', 40) }}" width="40" />
        </a>
        {{ setting('name') }}
    </div>

    @auth
        <!-- Search -->
        <li class="nav-item d-lg-none d-xl-inline">
            <form action="{{ url('search') }}" class="d-flex" method="get" role="search">
                <input aria-label="Search" class="form-control me-2 bg-light text-dark" name="query" placeholder="{{ trans('Search') }}"
                    type="search" value="{{ request()->get('query') }}" />
            </form>
        </li>

        <!-- Admin -->
        @if (Auth::user()->isAdmin())
            <div class="nav-item dropdown">
                <a aria-expanded="false" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                    <i class="fas fa-server d-inline d-sm-none"></i> <span
                        class="d-sm-inline d-none">{{ trans('Server administration') }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-end" role="menu">

                    <a class="dropdown-item" href="{{ url('/admin/settings') }}">
                        <i class="fa fa-cog me-2"></i> {{ trans('Settings') }}
                    </a>

                    <a class="dropdown-item" href="{{ url('/admin/user') }}">
                        <i class="fa fa-users me-2"></i> {{ trans('Users') }}
                    </a>

                    <a class="dropdown-item" href="{{ url('/admin/groupadmins') }}">
                        <i class="fa fa-users me-2"></i> {{ trans('Group admins') }}
                    </a>

                    <a class="dropdown-item" href="{{ url('/admin/undo') }}">
                        <i class="fa fa-trash me-2"></i> {{ trans('Recover deleted content') }}
                    </a>

                    <a class="dropdown-item" href="{{ route('admin.insights') }}" up-follow="false">
                        <i class="fa fa-line-chart me-2"></i> {{ trans('Insights') }}
                    </a>

                    <a class="dropdown-item" href="{{ url('/admin/logs') }}" up-follow="false">
                        <i class="fa fa-keyboard-o me-2"></i> {{ trans('Logs') }}
                    </a>
                </div>
            </div>
        @endif

        <div class="">
            @include('partials.navigation.profile')
        </div>
    @endauth

    @guest
        <li class="nav-item">
            <a class="nav-link" href="{{ url('login') }}" up-layer="new">
                {{ trans('Login') }}
            </a>
        </li>

        @can('create', App\User::class)
            <li class="nav-item">
                <a class="nav-link" href="{{ url('register') }}" up-layer="new">
                    {{ trans('Register') }}
                </a>
            </li>
        @endcan
    @endguest

    <div>
        @include('partials.navigation.locales')
    </div>

</nav>
