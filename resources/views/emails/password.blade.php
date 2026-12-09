@extends('emails.template')

@section('content')
    <p>{{ trans('You asked for a password change') }}}}</p>


    <a href="{{ url('password/reset/' . $token) }}">
        {{ trans('Click here to change your password') }}
    </a>


    <p style="font-size: 0.8em">{{ trans('If you don\'t want to change your password, do nothing') }}</p>
@endsection
