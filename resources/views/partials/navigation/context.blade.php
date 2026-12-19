<div class="nav-item">
    <div aria-expanded="false"  data-bs-toggle="menu" type="button">
        @if (Context::isGroup())
            {{ $group->name }}
            <small class="fs-xl fg-secondary">
                @if ($group->isOpen())
                    <i class="fa fa-lock-open" title="{{ trans('Public group') }}"></i>
                @elseif ($group->isClosed())
                    <i class="fa fa-lock" title="{{ trans('Closed group') }}"></i>
                @else
                    <i class="fa fa-eye-slash" title="{{ trans('Secret group') }}"></i>
                @endif
            </small>
        @endif

        @if (Context::isOverview())
            {{ trans('Overview') }}
        @endif

    </div>

    @auth
        <ul class="menu">

            @if (Auth::user()->groups()->count() > 0)
                <li>
                    <h6 class="menu-header">{{ trans('My groups') }}</h6>
                </li>

                @foreach (Auth::user()->groups as $group)
                    <a class="menu-item @if (Context::is($group)) active @endif"
                        href="{{ route('groups.show', $group) }}">{{ $group->name }}</a>
                @endforeach

                <li>
                    <hr class="menu-divider">
                </li>
            @endif

            <a class="menu-item @if (Context::isOverview()) active @endif" href="{{ route('index') }}">
                {{ trans('Overview') }}
            </a>

        </ul>
    @endauth
</div>
