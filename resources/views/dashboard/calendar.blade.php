@extends('app')

@section('content')
   @if (Context::isOverview())
        @include('partials.navigation.visibility')
    @endif

    <div class="mt-2 md:d-flex gap-2 align-items-center justify-content-between mb-2">
        <div class="mb-2">
            @include('partials.preferences-calendar')
        </div>
        <a class="btn-solid theme-primary" href="{{ route('calendarevents.create') }}">
            {{ trans('Add an event') }}
        </a>
    </div>

    <div class="mt-5 js-calendar" data-create-url="/calendarevents/create" data-json="{{ route('calendar.json') }}"
        data-locale="{{ App::getLocale() }}" id="calendar"></div>

    @include('dashboard.ical')
@endsection
