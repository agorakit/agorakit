@extends('dialog')

@section('content')
    <div>
        <h1>{{ trans('Are you sure you want to delete?') }}</h1>

        <p>{{ $calendarevent->name }}</p>

        {!! Form::model($calendarevent, [
            'method' => 'DELETE',
            'action' => ['GroupCalendarEventController@destroy', $group, $calendarevent],
        ]) !!}

        <div class="d-flex justify-content-between">
            <div class="form-group">
                {!! Form::submit(trans('Delete'), ['class' => 'btn-solid theme-danger']) !!}
            </div>
            <div>
                <a class="btn-link js-back" href="#" up-dismiss>{{ trans('Cancel') }}</a>
            </div>
        </div>

        {!! Form::close() !!}

    </div>
@endsection
