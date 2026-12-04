@extends('app')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>
            <span class="me-2">{{ $calendarevent->name }}</span>
            @if ($calendarevent->isPublic())
                <span class="tag d-inline-block">{{ trans('Public') }}</span>
            @elseif ($calendarevent->isPrivate())
                <span class="tag d-inline-block">{{ trans('Private') }}</span>
            @endif
        </h1>
        @include('calendarevents.dropdown')
    </div>

    <div class="row mb-4">


        @if ($calendarevent->hasCover())
            <div class="col-12 col-sm-5 col-md-4 mb-2 order-sm-2">
                <img alt="event cover" class="rounded" src="{{ route('calendarevents.cover', [$calendarevent, 'large']) }}" />
            </div>
        @endif


        <div class="col-12 col-sm-7 col-md-8">
            <div class="meta mb-3">
                {{ trans('Started by') }}
                <span class="user">
                    @if ($calendarevent->user)
                        <a href="{{ route('users.show', [$calendarevent->user]) }}">{{ $calendarevent->user->name }}</a>
                    @endif
                </span>
                {{ trans('in') }}
                <strong>
                    <a href="{{ route('groups.show', [$calendarevent->group]) }}">{{ $calendarevent->group->name }}</a>
                </strong>
                {{ dateForHumans($calendarevent->created_at) }}
            </div>

            <div class="tags mb-3">

            </div>
            <div class="tags mb-3">
                @if ($calendarevent->getSelectedTags()->count() > 0)
                    @foreach ($calendarevent->getSelectedTags() as $tag)
                        @include('tags.tag')
                    @endforeach
                @endif
            </div>

            <h3>{{ trans('Begins') }} : {{ $calendarevent->start->isoFormat('LLLL') }}</h3>

            @if ($calendarevent->stop > $calendarevent->start) <h3>{{ trans('Ends') }} : {{ $calendarevent->stop->isoFormat('LLLL') }}</h3>
            @endif

            @if ($calendarevent->hasRegistrationClosesAt())
                <div class="fw-bold">
                    {{ trans('Registration closes at :date')]) }}
                </div>
            @endif

            @if ($calendarevent->hasLocation())
                <div class="fw-bold">{{ trans('Location') }}</div>
                {{ $calendarevent->locationDisplay("long") }}
            @endif

            <div>
                {!! filter($calendarevent->body) !!}
            </div>
            <div id="participate-{{ $calendarevent->id }}">
                <div class="mt-3">
                    @include('participation.dropdown')
                </div>

                @if ($calendarevent->attending->count() > 0)
                    <h3 class="mt-3 mb-1">{{ trans('Users attending') }} ({{ $calendarevent->attending->count() }})</h3>

                    <div class="btn-list">
                        @foreach ($calendarevent->attending as $user)
                            @include('users.user-card')
                        @endforeach
                    </div>
                @endif

                @if ($calendarevent->notAttending->count() > 0)
                    <h3 class="mt-3 mb-1">{{ trans('Users not attending') }}
                        ({{ $calendarevent->notAttending->count() }})
                    </h3>

                    <div class="btn-list">
                        @foreach ($calendarevent->notAttending as $user)
                            @include('users.user-card')
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
