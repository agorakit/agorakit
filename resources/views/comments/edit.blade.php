@extends('app')

@section('content')
    <h1>{{ trans('Edit a comment') }}</h1>

    {!! Form::model($comment, ['action' => ['CommentController@update', $group, $discussion, $comment], 'files' => true]) !!}

    @include('comments.form')

    <div class="form-group mt-4">
        {!! Form::submit(trans('Save'), ['class' => 'btn-solid theme-primary']) !!}
    </div>

    {!! Form::close() !!}
@endsection
