@extends('app')

@section('content')
    <div class="md:d-flex gap-2 align-items-center justify-content-between mb-2">
        <div class="mb-2">
            @include('partials.preferences-calendar')
        </div>
        <a class="btn-solid theme-primary" href="{{ route('calendarevents.create') }}">
            {{ trans('Add an event') }}
        </a>
    </div>



    @if ($calendarevents->count() > 0)
        <div class="actions mb-4">
            @include('calendarevents.list', ['calendarevents' => $calendarevents])
        </div>
        {{ $calendarevents->render() }}
    @else
        <div class="alert mt-4">
            {{ trans('There is nothing here...yet!') }}
        </div>
    @endif

    @include('dashboard.ical')
@endsection
