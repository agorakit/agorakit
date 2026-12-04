@auth
    @if ($calendarevent->isRegistrationOpen(Carbon\Carbon::now()))
        <div class="participate-dropdown">
            <button aria-expanded="false" aria-haspopup="true" class="btn btn-outline-primary dropdown-toggle"
                data-bs-toggle="dropdown" id="dropdownMenuButton" type="button">
                @if (Auth::user()->isAttending($calendarevent))
                    <i class="fa fa-calendar-check-o me-2"></i> {{ trans('I will participate') }}
                @elseif (Auth::user()->isNotAttending($calendarevent))
                    <i class="fa fa-calendar-times-o me-2"></i> {{ trans('I will not participate') }}
                @else
                    <i class="fa fa-question-circle-o me-2"></i> {{ __('I don\'t know yet') }}
                @endif
            </button>
            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                <a class="dropdown-item"
                    href="{{ route('groups.calendarevents.participation.set', ['group' => $calendarevent->group, 'calendarevent' => $calendarevent, 'status' => 'yes']) }}"
                    up-cache="false" up-history="false" up-target="#participate-{{ $calendarevent->id }}">
                    {{ trans('I will participate') }}
                </a>

                <a class="dropdown-item"
                    href="{{ route('groups.calendarevents.participation.set', ['group' => $calendarevent->group, 'calendarevent' => $calendarevent, 'status' => 'no']) }}"
                    up-cache="false" up-history="false" up-target="#participate-{{ $calendarevent->id }}">
                    {{ trans('I will not participate') }}
                </a>

                <a class="dropdown-item"
                    href="{{ route('groups.calendarevents.participation.set', ['group' => $calendarevent->group, 'calendarevent' => $calendarevent, 'status' => 'maybe']) }}"
                    up-cache="false" up-history="false" up-target="#participate-{{ $calendarevent->id }}">
                    {{ __('I don\'t know yet') }}
                </a>

            </div>
        </div>
    @else
        <p>
            {!! trans('Registration closed') !!}
        </p>
    @endif
@endauth
