@extends('dialog')

@section('content')
    <h1>{{ __('Are you really sure you want to delete this groups and all it\'s content?') }}</h1>

    <strong>@lang('You are going to delete this group : ') {{ $group->name }}</strong>
    <p>@lang('Altough this can be undone by an admin please make sure you want this groups to be deleted before clicking')

        {!! Form::model($group, ['method' => 'DELETE', 'action' => ['GroupController@destroy', $group]]) !!}

    <div class="form-group">
        <a class="btn-solid theme-secondary" href="{{ route('groups.show', $group) }}">{{ trans('Cancel') }}</a>
        {!! Form::submit(trans('Click here to confirm'), ['class' => 'btn-solid theme-danger']) !!}
    </div>

    {!! Form::close() !!}
@endsection
