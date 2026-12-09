@extends('emails.template')

@section('content')
    <strong>{{ trans('Hello') }}</strong>

    <p>
        <a href="{{ route('users.show', $group_user) }}">{{ $group_user->name }}</a>
        {{ trans('thinks that you might want to join') }} "
        <a href="{{ route('groups.show', [$membership->group]) }}">{{ $membership->group->name }}</a>"
        {{ trans('inside') }} <a href="{{ route('index') }}">{{ setting('name') }}</a>
    </p>

    <p>
        {{ trans('this will allow you to be informed and to participate') }}
    </p>

    <strong>
        {{ trans('Here is the description of the group') }} :
    </strong>
    <p>
        {!! filter($membership->group->body) !!}</p>
    </p>

    <p>
        <a class="button" href="{{ $accept_url }}">
            {{ trans('Accept the invitation') }}
        </a>

        <a class="button" href="{{ $deny_url }}">
            {{ trans('Refuse the invitation') }}
        </a>
    </p>
@endsection
