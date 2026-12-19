@if (\Config::has('app.locales') and setting('show_locales_inside_navbar', true))
    <!-- locales -->
    <div class="nav-item menu-end">
        <a aria-expanded="false" class="nav-link" data-bs-toggle="menu" href="#" role="button">
            <i class="fa fa-globe"></i>
        </a>

        <ul class="menu">
            @foreach (\Config::get('app.locales') as $locale)
                @if (setting("show_locale_{$locale}", true))
                    <li>
                        <a class="menu-item locale-{{ $locale }}" href="{{ Request::url() }}?force_locale={{ $locale }}">
                            {{ strtoupper($locale) }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
