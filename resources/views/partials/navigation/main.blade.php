<nav class="primary">

    <div class="logo">
        <a href="{{ route('index') }}">
            <img alt="" height="40" src="{{ route('icon', 40) }}" width="40" />
        </a>

        <span class="name">{{ setting('name') }}</span>
    </div>

    @auth
        <!-- Search -->
        <form action="{{ url('search') }}" class="search" method="get" role="search">
            <input aria-label="Search" class="form-control me-2 bg-light text-dark" name="query" placeholder="{{ trans('Search') }}"
                type="search" value="{{ request()->get('query') }}" />
        </form>

        <!-- Admin -->
        @if (Auth::user()->isAdmin())
            @include('partials.navigation.admin')
        @endif

        @include('partials.navigation.profile')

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
