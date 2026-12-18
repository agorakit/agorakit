@if ($tags->count() > 0)
    <div class="block">
        <button class="btn-solid theme-secondary" type="button" id="dropdownMenuButton" data-bs-toggle="menu"
            aria-haspopup="true" aria-expanded="false">
            {{ trans('Filter') }}
            @if (request()->get('tag'))
                : {{ request()->get('tag') }}
            @endif
        </button>
        <div class="menu" aria-labelledby="dropdownMenuButton">
            <a up-target=".items" class="menu-item"
                href="{{ request()->fullUrlWithQuery(['tag' => null, 'page' => null]) }}">{{ trans('Show all') }}</a>
            <div class="menu-divider"></div>

            @foreach ($tags as $tag)
                <a up-target=".items" class="menu-item"
                    href="{{ request()->fullUrlWithQuery(['tag' => $tag->name, 'page' => null]) }}">
                    <span class="inline-block w-2 h-2 rounded-sm" style="background-color: {{ $tag->color }}"></span>
                    {{ $tag->name }}
                </a>
            @endforeach

        </div>
    </div>
@endif
