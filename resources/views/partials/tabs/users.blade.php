<nav class="secondary">

    <a class="nav-link @if (isset($tab) && $tab == 'profile') active @endif" href="{{ route('users.show', $user) }}">
        <i class="fa fa-user me-2"></i> <span class="d-none d-sm-inline">{{ trans('User profile') }}</span>
    </a>

    <a class="nav-link @if (isset($tab) && $tab == 'contact') active @endif" href="{{ route('users.contactform', $user) }}">
        <i class="fa fa-envelope-o me-2"></i> <span class="d-none d-sm-inline">{{ trans('Contact this user') }}</span>
    </a>

    @can('update', $user)
        <a class="nav-link @if (isset($tab) && $tab == 'edit') active @endif" href="{{ route('users.edit', $user) }}">
            <i class="fa fa-pencil me-2"></i>
            <span class="d-none d-sm-inline">{{ trans('Edit') }}</span>
        </a>
    @endcan

</nav>
