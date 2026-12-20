<div class="discussion-list" up-expand>

    @if ($discussion->user)
        <div class="avatar">
            @include('users.avatar', ['user' => $discussion->user])
        </div>
    @else
        <div class="avatar">
            (?)
        </div>
    @endif

    <div class="discussion">
        <div class="title">
            <a href="{{ route('groups.discussions.show', [$discussion->group, $discussion]) }}#unread">
                {{ $discussion->name }}
                @if ($discussion->isArchived())
                    [{{ trans('Archived') }}]
                @endif
            </a>
        </div>
        
        <div class="summary">
            {{ summary($discussion->body, 150) }}
        </div>

        @if ($discussion->getSelectedTags()->count() > 0)
            <div class="tags">
                @foreach ($discussion->getSelectedTags() as $tag)
                    @include('tags.tag')
                @endforeach
            </div>
        @endif

        <div class="meta">
            @if ($discussion->user)
                <span class="d-none d-md-inline">
                    {{ $discussion->user->name }}
                </span>
            @endif
            <strong>
                {{ $discussion->group->name }}
            </strong>
            {{ dateForHumans($discussion->updated_at) }}
        </div>
    </div>

    @if ($discussion->isPinned())
        <div class="me-2">
            <i class="fas fa-thumbtack" title="{{ trans('Pinned') }}"></i>
        </div>
    @endif
    <div>
        @if ($discussion->unReadCount() > 0)
            <span class="badge badge-pill">
                {{ $discussion->unReadCount() }}
            </span>
        @endif
    </div>
    @include('discussions.dropdown')

</div>
