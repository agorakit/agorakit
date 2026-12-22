<div class="calendarevent" id="event-{{ $calendarevent->id }}">

    @if ($calendarevent->hasCover())
        <img class="cover" src="{{ route('calendarevents.cover', [$calendarevent, 'medium']) }}" />
    @else
        <img class="cover" src="/images/group.svg" />
    @endif
    <div class="presentation">
        <h2 class="name">
            <a href="{{ route('groups.calendarevents.show', [$calendarevent->group, $calendarevent]) }}">
                {{ $calendarevent->name }}
            </a>
        </h2>
        @include('calendarevents.dropdown')

        <div class="datetime">
            {{ $calendarevent->start->isoFormat('ll') }}
            @if ($calendarevent->start->format('d') != $calendarevent->stop->format('d'))
                -
                {{ $calendarevent->stop->isoFormat('ll') }}
            @endif
        </div>

        <div class="mb-2">
            {{ summary($calendarevent->body) }}
        </div>

        <div class="meta">
            <div>
                @if ($calendarevent->isPublic())
                    <i class="fa fa-eye me-1"></i>{{ trans('Public') }}
                @elseif ($calendarevent->isPrivate())
                    <i class="fa fa-eye me-1"></i>{{ trans('Private') }}
                @endif
            </div>
            <div>
                <i class="fa fa-clock-o me-1"></i>
                {{ $calendarevent->start->isoFormat('LT') }}
                @if ($calendarevent->stop > $calendarevent->start)
                    - {{ $calendarevent->stop->isoFormat('LT') }}
                @endif
            </div>

            @if ($calendarevent->hasLocation())
                <div>
                    <i class="fa fa-map-marker me-1"></i> {{ $calendarevent->locationDisplay('long') }}
                </div>
            @endif

            @if ($calendarevent->attending->count() > 0)
                <div>
                    <i class="fa fa-users me-1"></i> {{ $calendarevent->attending->count() }}
                    {{ trans('participants') }}
                </div>
            @endif
        </div>

        <div class="mt-auto" id="participate-{{ $calendarevent->id }}">
            @if ($calendarevent->attending->count() > 0)
                <div class="participants">
                    @foreach ($calendarevent->attending as $user)
                        @include('users.avatar')
                    @endforeach
                </div>
            @endif
            @can('participate', $calendarevent)
                <div class="mt-3">
                    @include('participation.dropdown')
                </div>
            @endcan
        </div>
    </div>

</div>
