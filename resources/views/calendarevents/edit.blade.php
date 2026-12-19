@extends('app')

@section('content')
    <h1>{{ trans('Modify') }} <strong>"{{ $calendarevent->name }}"</strong></h1>

    {!! Form::model($calendarevent, [
        'action' => ['GroupCalendarEventController@update', $calendarevent->group, $calendarevent],
        'files' => true,
    ]) !!}

    @include('calendarevents.form')

    <div class="form-group">
        {!! Form::submit(trans('Save'), ['class' => 'btn-solid theme-primary']) !!}
    </div>

    {!! Form::close() !!}
@endsection
