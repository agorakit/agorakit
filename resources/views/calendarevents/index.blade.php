@extends('app')

@section('content')
    @auth
        <div class="flex mb-2 justify-content-between">

            <div class="mb-2">
                <div class="btn-group" role="group">

                    <a class="@if ($type == 'list') btn-outline theme-primary @else btn-solid theme-primary @endif"
                        href="?type=grid"><i class="fa fa-calendar me-2"></i>
                        {{ trans('Grid') }}</a>
                    <a class="@if ($type == 'grid') btn-outline theme-primary @else btn-solid theme-primary @endif"
                        href="?type=list"><i class="fa fa-list me-2"></i>
                        {{ trans('List') }}</a>
                </div>
            </div>

        </div>
    @endauth



    @if ($type == 'grid')
        @can('create-calendarevent', $group)
            <div class="mb-4">
                <a class="btn-solid theme-primary" href="{{ route('groups.calendarevents.create', $group) }}">
                    {{ trans('Add an event') }}
                </a>
            </div>
        @endcan
        <div class="js-calendar" data-create-url="{{ route('groups.calendarevents.create', $group) }}"
            data-json="{{ route('groups.calendarevents.index.json', $group) }}" data-locale="{{ App::getLocale() }}"
            id="calendar"></div>
    @endif

    @if ($type == 'list')
        @include('calendarevents.list', ['calendarevents' => $calendarevents])
        {{ $calendarevents->render() }}
    @endif

    @include('calendarevents.ical')
@endsection
