<div class="group @if ($group->isArchived()) is-archived @endif" up-expand>
    <a href="{{ route('groups.show', $group) }}">
        @if ($group->isPinned())
            <div class="is-pinned" title="{{ trans('Pinned') }}">
                <i class="far fa-star"></i>
            </div>
        @endif

        @if ($group->isArchived())
            <div class="is-archived" title="{{ trans('Archived') }}">
                <i class="fas fa-archive"></i>
            </div>
        @endif

        @if ($group->hasCover())
            <img alt="" class="cover" src="{{ route('groups.cover', [$group, 'medium']) }}" />
        @else
            <img alt="" class="cover" src="/images/group.svg" />
        @endif

        @auth
            @if (Auth::user()->isAdminOf($group))
                <div class="is-admin">{{ trans('administrator') }}
                </div>
            @elseif(Auth::user()->isMemberOf($group))
                <div class="is-member">{{ trans('member') }}
                </div>
            @endif
            @if (Auth::user()->isCandidateOf($group))
                <div class="is-candidate">
                    {{ trans('candidate') }}
                </div>
            @endif
        @endauth

        <div class="presentation">
            <h2 class="name">
                {{ $group->name }}
                @if ($group->isOpen())
                    <i class="text-xs text-gray-500 fa fa-globe" title="{{ trans('Public group') }}"></i>
                @elseif($group->isClosed())
                    <i class="text-xs text-gray-500 fa fa-lock" title="{{ trans('Closed group') }}"></i>
                @else
                    <i class="text-xs text-gray-500 fa fa-eye-slash" title="{{ trans('Secret group') }}"></i>
                @endif
            </h2>

            <div>
                {{ summary($group->body) }}

                @if ($group->tags->count() > 0)
                    <div class="d-flex gap-1 flex-wrap my-2">
                        @foreach ($group->getSelectedTags() as $tag)
                            @include('tags.tag')
                        @endforeach
                    </div>
                @endif

                @auth
                    @if (Auth::user()->isMemberOf($group))
                        @if ($group->hasLocation())
                            <div class="text-body-secondary mt-3"><i class="fa fa-map-marker"></i> {{ $group->locationDisplay() }}</div>
                        @endif
                    @endif
                @endauth

            </div>
        </div>

        @auth
            <div class="meta">

                <div>
                    <i class="far fa-comments me-1"></i>
                    <span> {{ $group->discussions->count() }}</span>
                </div>

                <div>
                    <i class="far fa-calendar-alt me-1"></i>
                    <span>{{ $group->calendarevents->count() }}</span>
                </div>
                <div>
                    <i class="fas fa-users me-1"></i>
                    <span>{{ $group->users->count() }}</span>
                </div>

                <div>
                    <i class="far fa-lightbulb me-1"></i>
                    <span>{{ $group->updated_at->diffForHumans() }}</span>
                </div>

            </div>
        @endauth
    </a>
</div>
