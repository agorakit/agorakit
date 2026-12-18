<nav class="navbar md:navbar-expand bg-body" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('index') }}">
            @if (Storage::exists('public/logo/favicon.png'))
                <img src="{{ asset('storage/logo/favicon.png') }}" width="40" height="40" />
            @else
                <img src="/images/logo-white.svg" width="40" height="40" />
            @endif
            {{ setting('name') }}
        </a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer"
            aria-controls="navbarDrawer" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav navbar-nav me-auto">
                    @auth
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                {{ trans('Your groups') }}
                            </button>
                            <div class="menu">
                                @forelse (Auth::user()->groups()->orderBy('name')->get() as $group)
                                    <a up-target="body" class="menu-item"
                                        href="{{ route('groups.show', $group) }}">{{ $group->name }}</a>
                                @empty
                                    <a class="menu-item" href="{{ route('index') }}">{{ trans('Please join a group') }}</a>
                                @endforelse
                                <hr class="menu-divider">
                                <a up-target="body" class="menu-item" href="{{ route('groups.create') }}">
                                    {{ trans('Create a new group') }}
                                </a>

                            </div>
                        </li>
                    @endauth

                    <li class="nav-item">
                        <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                            {{ trans('Overview') }}
                        </button>
                        <div class="menu">
                            <a class="menu-item" href="{{ route('groups.index') }}">
                                <i class="fa fa-layer-group"></i> {{ trans('All groups') }}
                            </a>

                            <a up-cache="false" class="menu-item" href="{{ route('discussions') }}">
                                <i class="fa fa-comments-o"></i> {{ trans('Discussions') }}
                            </a>

                            <a class="menu-item" href="{{ route('calendar') }}">
                                <i class="fa fa-calendar"></i> {{ trans('Calendar') }}
                            </a>

                            <a class="menu-item" href="{{ route('tags.index') }}">
                                <i class="fa fa-tag"></i> {{ trans('Tags') }}
                            </a>

                            <a class="menu-item" href="{{ route('map') }}">
                                <i class="fa fa-map-marker"></i> {{ trans('Map') }}
                            </a>
                            <a class="menu-item" href="{{ route('files') }}">
                                <i class="fa fa-files-o"></i> {{ trans('Files') }}
                            </a>

                            <a class="menu-item" href="{{ route('users') }}">
                                <i class="fa fa-users"></i> {{ trans('Users') }}
                            </a>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pages.help') }}">
                            {{ trans('Help') }}
                        </a>
                    </li>


                    <!-- locales -->
                    @if (\Config::has('app.locales'))
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                {{ strtoupper(app()->getLocale()) }}
                            </button>
                            <div class="menu">
                                @foreach (\Config::get('app.locales') as $locale)
                                    @if ($locale !== app()->getLocale())
                                        <a class="menu-item"
                                            href="{{ Request::url() }}?force_locale={{ $locale }}">
                                            {{ strtoupper($locale) }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </li>
                    @endif



                    @auth
                        <!-- User profile -->
                        <li class="nav-item">
                            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                                <span class="avatar"><img src="{{ route('users.cover', [Auth::user(), 'small']) }}"
                                        class="avatar-img" /></span>
                                {{ Auth::user()->name }} <span class="caret"></span>
                            </button>

                            <div class="menu" role="menu">
                                <a class="menu-item" href="{{ route('users.show', Auth::user()) }}"><i
                                        class="fa fa-btn fa-user"></i> {{ trans('messages.profile') }}</a>
                                <a class="menu-item" href="{{ route('users.edit', Auth::user()) }}"><i
                                        class="fa fa-btn fa-edit"></i> {{ trans('messages.edit_my_profile') }}</a>

                                <a class="menu-item" href="{{ url('/logout') }}"
                                    onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                    <i class="fa fa-btn fa-sign-out"></i> {{ trans('messages.logout') }}
                                </a>

                                <form id="logout-form" action="{{ url('/logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @honeypot
                                </form>


                                <!-- Admin -->
                                @if (Auth::user()->isAdmin())
                                    <div class="menu-divider"></div>
                                    <h6 class="menu-header">Admin</h6>

                                    <a class="menu-item" href="{{ url('/admin/settings') }}">
                                        <i class="fa fa-cog"></i> Settings
                                    </a>

                                    <a class="menu-item" href="{{ url('/admin/user') }}">
                                        <i class="fa fa-users"></i> Users
                                    </a>

                                    <a class="menu-item" href="{{ url('/admin/groupadmins') }}">
                                        <i class="fa fa-users"></i> Group admins
                                    </a>

                                    <a class="menu-item" href="{{ url('/admin/undo') }}">
                                        <i class="fa fa-trash"></i> Recover content
                                    </a>

                                    <a class="menu-item" href="{{ action('Admin\InsightsController@index') }}">
                                        <i class="fa fa-line-chart"></i> {{ trans('messages.insights') }}
                                    </a>

                                    <a class="menu-item" href="{{ url('/admin/logs') }}">
                                        <i class="fa fa-keyboard-o"></i> Logs
                                    </a>
                                @endif

                            </div>

                        </li>



                        <form class="d-flex" role="search" action="{{ route('search') }}">
                            <input class="form-control" type="search" placeholder="{{ trans('Search') }}"
                                aria-label="Search" name="query" />
                            <button class="btn-solid btn-icon theme-secondary" type="submit">
                                <span class="fa fa-search"></span>
                            </button>
                        </form>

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

                </ul>

            </div>
        </dialog>
    </div>
</nav>
