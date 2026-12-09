@extends('emails.template')

@section('content')
    <h1>{{ trans('You sent an email that was not delivered') }}</h1>

    <h2>
        {{ $reason }}
    </h2>
    <p>
        Original message subject : {{ $subject }}
    </p>

    <h2>
        Original message body :
    </h2>
    <p>
        {{ $body }}
    </p>
@endsection
