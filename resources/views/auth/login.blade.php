@extends('dialog')

@section('content')
    <h1 class="d-flex mb-4">
        <img alt="" class="rounded" height="40" src="{{ route('icon', 40) }}" width="40" />
        <div class="ms-2">
            {{ setting('name') }} : {{ strtolower(trans('Login')) }}
        </div>

    </h1>

    <form action="{{ url('/login') }}" class="mb-5" method="POST">

        @csrf
        @honeypot

        <div class="form-group mb-3">
            <label class="form-label">{{ trans('Username or Email') }}</label>
            <input class="form-control" name="login" required="required" type="text"
                value="{{ old('username') ?: old('email') }}">
        </div>

        <div class="form-group mb-3">
            <label class="form-label">{{ trans('Password') }}</label>
            <input class="form-control" name="password" type="password">
            <div class="form-text">
                @lang('If you lost your password, leave it blank, we will send you a login link by email')
            </div>
        </div>

        <div class="form-field mb-3">
            <input checked class="check" id="remember_me" name="remember" type="checkbox" value="1">
            <label for="remember_me">
                {{ trans('Remember me') }}
            </label>
        </div>

        <div class="flex justify-content-between align-items-center my-4">

            <button class="btn-solid theme-primary" type="submit">{{ trans('Login') }}</button>
            <a class="ms-4" href="{{ route('password.request') }}">{{ trans('Password reset') }}</a>
        </div>

    </form>

    <div class="alert alert theme-primary" role="alert">
        <i aria-hidden="true" class="fa fa-info-circle"></i>
        <a href="{{ route('register') }}">@lang('Click here to register a new account')</a>
    </div>
@endsection
