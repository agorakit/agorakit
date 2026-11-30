<header>

    <nav class="title">
        <button aria-controls="sidebar" aria-expanded="false" id="sidebar-toggle" type="button">
            <i aria-hidden="true" class="fa fa-bars"></i>
        </button>
        <div class="nav-item me-3 flex-shrink-0">
            <a href="{{ route('index') }}">
                <img alt="" height="40" src="{{ route('icon', 40) }}" width="40" />
            </a>
        </div>

        <div>
            @if (isset($title))
                {{ $title }}
            @elseif (Context::isGroup())
                {{ $group->name }}
            @elseif (Context::isOverview())
                {{ trans('Overview') }}
            @elseif (Context::isUser())
                {{ $user->name }} <em>({{ '@' . $user->username }})</em>
            @else
                {{ setting('name') }}
            @endif

        </div>

    </nav>

    <nav class="profile">
        @auth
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

</header>

<div>
    @if (Context::isGroup())
        @include('partials.tabs.groups')
    @endif

    @if (Context::isUser())
        @include('partials.tabs.users')
    @endif
</div>
