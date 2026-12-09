@extends('emails.template')

@section('content')
    <h1>{{ trans('Thank you for joining') }} "{{ setting('name') }}"</h1>

    <p>
        {{ trans('We need to confirm your account') }}
    </p>

    <a class="button" href="{{ action('Auth\RegisterController@confirmEmail', [$user->getToken()]) }}">
        {{ trans('Click to confirm') }}
    </a>

    <small>{{ trans('If you didn\'t ask to join') }} "{{ setting('name') }}", {{ trans('Do nothing') }}.</small>
@endsection
