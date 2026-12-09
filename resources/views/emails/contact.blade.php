@extends('emails.template')

@section('content')
    <strong>{{ trans('Hello') }} {{ $to_user->name }},</strong>

    <p>
        <a href="{{ route('users.show', $from_user) }}">{{ $from_user->name }}</a> {{ trans('sent you a message') }} :
    </p>

    <p>
        {!! filter(nl2br($body)) !!}
    </p>

    <p>
        <a class="button" href="{{ route('users.contactform', $from_user) }}">
            {{ trans('Reply') }}
        </a>
    </p>

    @unless ($reveal_email)
        <small>{{ trans('Don\'t reply to this email, use the reply button(s) instead') }}</small>
    @endunless
@endsection
