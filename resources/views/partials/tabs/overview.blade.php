<nav class="secondary">

    <a class="nav-link @if (isset($tab) && $tab == 'homepage') active @endif" href="{{ route('presentation') }}">
        <i class="fas fa-info-circle"></i> <span class="ms-2 d-none d-lg-inline">{{ trans('Presentation') }}</span>
    </a>

    <a class="nav-link @if (isset($tab) && $tab == 'groups') active @endif" href="{{ route('groups.index') }}">
        <i class="fa fa-cubes"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Groups') }}</span>
    </a>

    <a class="nav-link @if (isset($tab) && $tab == 'discussions') active @endif" href="{{ route('discussions') }}">
        <i class="fa fa-comments"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Latest discussions') }}</span>
    </a>

    <a class="nav-link @if (isset($tab) && $tab == 'calendarevents') active @endif" href="{{ route('calendar') }}">
        <i class="fa fa-calendar"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Calendar') }}</span>
    </a>

    @auth

        <a class="nav-link @if (isset($tab) && $tab == 'files') active @endif" href="{{ route('files') }}">
            <i class="fa fa-files-o"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Files') }}</span>
        </a>

        <a class="nav-link @if (isset($tab) && $tab == 'users') active @endif" href="{{ route('users') }}">
            <i class="fa fa-users"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Members') }}</span>
        </a>

        <a class="nav-link @if (isset($tab) && $tab == 'map') active @endif" href="{{ route('map') }}">
            <i class="fa fa-map-marker"></i> <span class="ms-2 d-none d-lg-inline ">{{ trans('Map') }}</span>
        </a>

    @endauth

</nav>
