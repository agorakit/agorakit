<div class="dropdown nav-item">
    <div aria-expanded="false" class="dropdown-toggle" data-bs-toggle="dropdown" type="button">
        @if (Context::isGroup())
            {{ $group->name }}
            <small class="fs-4 text-secondary">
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
        <ul class="dropdown-menu">

            @if (Auth::user()->groups()->count() > 0)
                <li>
                    <h6 class="dropdown-header">{{ trans('My groups') }}</h6>
                </li>

                @foreach (Auth::user()->groups as $group)
                    <a class="dropdown-item @if (Context::is($group)) active @endif"
                        href="{{ route('groups.show', $group) }}">{{ $group->name }}</a>
                @endforeach

                <li>
                    <hr class="dropdown-divider">
                </li>
            @endif

            <a class="dropdown-item @if (Context::isOverview()) active @endif" href="{{ route('index') }}">
                {{ trans('Overview') }}
            </a>

        </ul>
    @endauth
</div>
