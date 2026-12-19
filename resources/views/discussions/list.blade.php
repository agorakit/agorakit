<div>
    @auth

        @if (Context::isOverview())
            @include('partials.navigation.visibility')
        @endif

        <div class="d-flex justify-content-between mb-2">
            @if (Context::isGroup())
                @can('create-discussion', $group)
                    <a class="btn-solid theme-primary me-2" href="{{ route('groups.discussions.create', $group) }}">
                        {{ trans('Start a new discussion') }}
                    </a>
                @endcan

                <form action="{{ route('groups.discussions.index', $group) }}" method="GET" role="search" up-autosubmit up-target=".discussions"
                    up-watch-delay="500">
                    <input aria-label="Search" class="form-control" name="search" placeholder="{{ trans('Search') }}..." type="text"
                        value="{{ Request::get('search') }}">
                </form>
            @endif

            @if (Context::isOverview())
                <a class="btn-solid theme-primary me-2" href="{{ route('discussions.create') }}">
                    {{ trans('Start a new discussion') }}
                </a>

                <form action="{{ route('discussions') }}" method="GET" role="search" up-autosubmit up-target=".discussions"
                    up-watch-delay="500">
                    <input aria-label="Search" class="form-control" name="search" placeholder="{{ trans('Search') }}..." type="text"
                        value="{{ Request::get('search') }}">
                </form>
            @endif
        </div>

    @endauth

    <div class="mt-4">
        @forelse($discussions as $discussion)
            @include('discussions.discussion')
        @empty
            @include('partials.empty')
        @endforelse
    </div>

    <div class="mt-16 fg-secondary">
        <a class="btn-solid theme-secondary" href="{{ route('discussions.feed') }}"><i class="fas fa-rss"></i> RSS</a>
    </div>
</div>
