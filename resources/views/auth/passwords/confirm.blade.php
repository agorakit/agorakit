@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="md:col-8">
            <div class="card">
                <div class="card-header">{{ trans('Confirm Password') }}</div>

                <div class="card-body">
                    {{ trans('Please confirm your password before continuing.') }}

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf
                        @honeypot

                        <div class="form-group row">
                            <label for="password" class="md:col-4 col-form-label md:text-right">{{ trans('Password') }}</label>

                            <div class="md:col-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="md:col-8 md:offset-4">
                                <button type="submit" class="btn-solid theme-primary">
                                    {{ trans('Confirm Password') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn-link" href="{{ route('password.request') }}">
                                        {{ trans('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
