<div class="ml-auto dropdown">
    <a aria-expanded="false" aria-haspopup="true" class="btn btn-pills" data-bs-toggle="dropdown" id="dropdownMenuButton" type="button">
        <i class="fas fa-ellipsis-h"></i>
    </a>

    <div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-end">

        @can('update', $file)
            <a class="dropdown-item" href="{{ route('groups.files.edit', [$file->group, $file]) }}">
                <i class="fa fa-pencil me-2"></i>
                {{ trans('Edit') }}
            </a>
        @endcan

        @can('delete', $file)
            <a class="dropdown-item" href="{{ route('groups.files.deleteconfirm', [$file->group, $file]) }}">
                <i class="fa fa-trash me-2"></i>
                {{ trans('Delete') }}
            </a>
        @endcan

        @can('pin', $file)
            <a class="dropdown-item" href="{{ route('groups.files.pin', [$file->group, $file]) }}" up-cache="false" up-scroll="restore">
                <i class="fa fa-thumbtack me-2"></i>
                @if ($file->isPinned())
                    {{ trans('Unpin') }}
                @else
                    {{ trans('Pin') }}
                @endif
            </a>
        @endcan

        @can('archive', $file)
            <a class="dropdown-item" href="{{ route('groups.files.archive', [$file->group, $file]) }}" up-cache="false" up-scroll="restore">
                <i class="fa fa-archive me-2"></i>
                @if ($file->isArchived())
                    {{ trans('Unarchive') }}
                @else
                    {{ trans('Archive') }}
                @endif
            </a>
        @endcan

    </div>
</div>
