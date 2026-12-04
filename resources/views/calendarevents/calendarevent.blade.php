<div class="card card-sm h-100" id="event-{{ $calendarevent->id }}" up-expand>

    @if ($calendarevent->hasCover())
        <img alt="event cover" class="card-img-top"
            src="{{ route('calendarevents.cover', [$calendarevent, 'medium']) }}" />
    @else
        <img alt="" class="card-img-top" src="/images/group.svg" />
    @endif


    <div class="card-body d-flex flex-column">
        <h5 class="card-title d-flex justify-content-between">
            <a href="{{ route('groups.calendarevents.show', [$calendarevent->group, $calendarevent]) }}">
                {{ $calendarevent->name }}
            </a>
            @include('calendarevents.dropdown')

        </h5>
        <h6 class="card-subtitle mb-2 text-body-secondary">
            {{ $calendarevent->start->isoFormat('ll') }}
            @if ($calendarevent->start->format('d') != $calendarevent->stop->format('d'))
                -
                {{ $calendarevent->stop->isoFormat('ll') }}
            @endif
        </h6>



        <div class="mb-2">
            {{ summary($calendarevent->body) }}
        </div>

        <div class="text-meta text-truncate mb-2">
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
                <div class="avatar-list avatar-list-stacked">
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
