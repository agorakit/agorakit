@extends('dialog')

@section('content')
    <h1>{{ trans('Unattend') }} "{{ $calendarevent->name }}"</h1>
    <div class="meta mb-2">
        {{ $calendarevent->start->format('d/m/Y H:i') }} - {{ $calendarevent->locationDisplay() }}
    </div>
    <div class="summary mb-4">{{ summary($calendarevent->body) }}</div>

    <div class="mt-5 d-flex justify-content-between align-items-center">
        {!! Form::open(['route' => ['groups.calendarevents.unattend', $group, $calendarevent], 'up-target' => '.main']) !!}
        {!! Form::submit(trans('Unattend'), ['class' => 'btn-solid theme-primary']) !!}
        {!! Form::close() !!}
    </div>
@endsection
