<div class="btn-group mb-4" role="group">
    <a class="btn btn-sm @if (Context::is('joined')) active @endif"
        href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'joined']) }}">
        {{ trans('My groups') }}
    </a>

    <a class="btn btn-sm
            @if (Context::is('public')) active @endif"
        href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'public']) }}">
        {{ trans('Public groups') }}
    </a>

    @if (Auth::check() && Auth::user()->isAdmin())
        <a class="btn btn-sm @if (Context::is('all')) active @endif"
            href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'all']) }}">
            {{ trans('All groups (admin)') }}
        </a>
    @endif
</div>
