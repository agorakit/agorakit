@extends('dialog')

@section('content')
    <div class="container">
        <h1>{{ trans('Reset Password') }}</h1>

        @if (session('status'))
            <div class="alert alert theme-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            @honeypot

            <div class="form-group">
                <label for="email">{{ trans('E-Mail Address') }}</label>

                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror

                </div>

                <div class="form-group mt-4">

                    <button type="submit" class="btn-solid theme-primary">
                        {{ trans('Send Password Reset Link') }}
                    </button>

                </div>
            </form>

        </div>
    </div>
@endsection
