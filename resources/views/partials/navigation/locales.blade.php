@if (\Config::has('app.locales') and setting('show_locales_inside_navbar', true))
    <!-- locales -->
    <details>
        <summary aria-haspopup="menu"> <i class="fa fa-globe"></i></summary>
        <ul role="menu">
            @foreach (\Config::get('app.locales') as $locale)
                @if (setting("show_locale_{$locale}", true))
                    <li>
                        <a class="dropdown-item locale-{{ $locale }}" href="{{ Request::url() }}?force_locale={{ $locale }}">
                            {{ strtoupper($locale) }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </details>
@endif
