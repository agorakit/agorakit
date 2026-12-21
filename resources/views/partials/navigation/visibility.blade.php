<div class="btn-group btn-group-sm mb-4" role="group">
    <a class="btn-subtle theme-secondary @if (Context::is('joined')) active @endif"
        href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'joined']) }}">
        {{ trans('My groups') }}
    </a>

    <a class="btn-subtle theme-secondary @if (Context::is('public')) active @endif"
        href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'public']) }}">
        {{ trans('Public groups') }}
    </a>

    @if (Auth::check() && Auth::user()->isAdmin())
        <a class="btn-subtle theme-secondary @if (Context::is('all')) active @endif"
            href="{{ url()->query(url()->current(), ['set_preference' => 'show', 'value' => 'all']) }}">
            {{ trans('All groups (admin)') }}
        </a>
    @endif
</div>
