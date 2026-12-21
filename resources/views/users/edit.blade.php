@extends('app')

@section('content')
    <h1>{{ trans('Modify') }} "{{ $user->name }}"</h1>

    {!! Form::model($user, ['action' => ['UserController@update', $user], 'files' => true]) !!}

    @include('users.form')

    <div class="form-group mb-5">
        {!! Form::submit(trans('Save'), ['class' => 'btn-solid theme-primary']) !!}
    </div>

    {!! Form::close() !!}

    <h3 style="margin-top: 200px">Delete my account</h3>
    <div class="alert alert theme-warning">Please note that undoing this will be impossible after some time, and will require admin
        work</div>
    <a class="btn-solid theme-danger" href="{{ route('users.delete', $user) }}">Click here to delete your account</a>
@endsection
