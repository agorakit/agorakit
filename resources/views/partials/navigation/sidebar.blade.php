<nav class="sidebar" id="sidebar">

    @auth
        <span class="title">{{ trans('My groups') }}</span>
        @forelse (Auth::user()->groups as $my_group)
            <a href="{{ route('groups.show', $my_group) }}"><i aria-hidden="true" class="fa fa-cube"></i> {{ $my_group->name }}</a>
        @empty
            {{ trans('You are not subscribed to a group yet') }}
        @endforelse
    @endauth

    <span class="title">{{ trans('Overview') }}</span>

    <a href="{{ route('presentation') }}">
        <i class="fas fa-info-circle"></i> {{ trans('Presentation') }}
    </a>

    <a href="{{ route('groups') }}">
        <i class="fa fa-cubes"></i> {{ trans('Groups') }}
    </a>

    <a href="{{ route('discussions') }}">
        <i class="fa fa-comments"> </i> {{ trans('Discussions') }}
    </a>

    <a href="{{ route('calendar') }}">
        <i class="fa fa-calendar"></i> {{ trans('Calendar') }}
    </a>

    @auth
        <a href="{{ route('users') }}">
            <i class="fa fa-users"></i> {{ trans('Users') }}
        </a>

        <a href="{{ route('map') }}">
            <i class="fa fa-map-marker"></i> {{ trans('Map') }}
        </a>

        <!-- Search -->
        <span class="title">{{ trans('Search') }}</span>
        <form action="{{ url('search') }}" class="d-flex" method="get" role="search">
            <div class="input-group">
                <input aria-label="Search" class="form-control" name="query" placeholder="{{ trans('Search') }}"
                    type="search" value="{{ request()->get('query') }}" />
                <button type="submit" class="btn btn-secondary" value="{{ trans('search') }}">
                <span class="fa fa-search"></span>
                </button>
            </div>
        </form>

    @endauth

    @auth
        @if (Auth::user()->isAdmin())
            <span class="title">{{ trans('Server administration') }}</span>
            <a href="{{ url('/admin/settings') }}">
                <i class="fa fa-cog me-2"></i> {{ trans('Settings') }}
            </a>

            <a href="{{ url('/admin/user') }}">
                <i class="fa fa-users me-2"></i> {{ trans('Users') }}
            </a>

            <a href="{{ url('/admin/groupadmins') }}">
                <i class="fa fa-users me-2"></i> {{ trans('Group admins') }}
            </a>

            <a href="{{ url('/admin/undo') }}">
                <i class="fa fa-trash me-2"></i> {{ trans('Recover deleted content') }}
            </a>

            <a href="{{ action('Admin\InsightsController@index') }}" up-follow="false">
                <i class="fa fa-line-chart me-2"></i> {{ trans('Insights') }}
            </a>

            <a href="{{ url('/admin/logs') }}" up-follow="false">
                <i class="fa fa-keyboard-o me-2"></i> {{ trans('Logs') }}
            </a>
        @endif
    @endauth

</nav>
