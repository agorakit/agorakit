@extends('emails.template')

@section('content')
    <strong>{{ trans('Hello') }} {{ $user->name }},</strong>

    <p>
        @lang('You asked for a login link, click on the button below to login')
    </p>

    <p>
        @lang('This link will expire in 30 minutes')
    </p>


    <a class="button" href="{{ $login_url }}">
        @lang('Click here to login')
    </a>

    <p>
        @lang('If you didn\'t ask for this login link, simply do nothing.')
    </p>
@endsection
