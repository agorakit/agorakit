{{-- this dropdown is shown on discussion show pages and on discussion summary pages --}}
@auth
    <details>
        <summary aria-haspopup="menu"> <i class="fas fa-ellipsis-h"></i></summary>
        <ul class="menu-right" role="menu">
            @can('update', $discussion)
                <a class="dropdown-item" href="{{ route('groups.discussions.edit', [$discussion->group, $discussion]) }}">
                    <i class="fa fa-pencil me-2"></i>
                    {{ trans('Edit') }}
                </a>
            @endcan

            @can('delete', $discussion)
                <a class="dropdown-item" href="{{ route('groups.discussions.deleteconfirm', [$discussion->group, $discussion]) }}">
                    <i class="fa fa-trash me-2"></i>
                    {{ trans('Delete') }}
                </a>
            @endcan

            @can('pin', $discussion)
                <a class="dropdown-item" href="{{ route('groups.discussions.pin', [$discussion->group, $discussion]) }}""
                    up-target="#discussion-{{ $discussion->id }}">
                    <i class="fa fa-thumbtack me-2"></i>
                    @if ($discussion->isPinned())
                        {{ trans('Unpin') }}
                    @else
                        {{ trans('Pin') }}
                    @endif
                </a>
            @endcan

            @can('archive', $discussion)
                <a class="dropdown-item" href="{{ route('groups.discussions.archive', [$discussion->group, $discussion]) }}"
                    up-target="#discussion-{{ $discussion->id }}">
                    <i class="fa fa-archive me-2"></i>
                    @if ($discussion->isArchived())
                        {{ trans('Unarchive') }}
                    @else
                        {{ trans('Archive') }}
                    @endif
                </a>
            @endcan

            @auth
                <a class="dropdown-item" href="{{ route('groups.discussions.history', [$discussion->group, $discussion]) }}" up-layer="root"><i
                        class="fa fa-history me-2"></i>
                    {{ trans('Show history') }}</a>
            @endauth
        </ul>
    </details>
@endauth
