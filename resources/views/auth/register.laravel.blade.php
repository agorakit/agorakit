@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="md:col-8">
            <div class="card">
                <div class="card-header">{{ trans('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        @honeypot

                        <div class="form-group row">
                            <label for="name" class="md:col-4 col-form-label md:text-right">{{ trans('Name') }}</label>

                            <div class="md:col-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="md:col-4 col-form-label md:text-right">{{ trans('E-Mail Address') }}</label>

                            <div class="md:col-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="md:col-4 col-form-label md:text-right">{{ trans('Password') }}</label>

                            <div class="md:col-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="md:col-4 col-form-label md:text-right">{{ trans('Confirm Password') }}</label>

                            <div class="md:col-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="md:col-6 md:offset-4">
                                <button type="submit" class="btn-solid theme-primary">
                                    {{ trans('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
