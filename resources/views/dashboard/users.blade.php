@extends('app')

@section('content')

    @if (Context::isOverview())
        @include('partials.navigation.visibility')
    @endif

    <div class="d-flex flex-wrap justify-content-between mb-3">
        <form action="{{ route('users') }}" class="form-inline" method="GET" role="search" up-autosubmit up-target=".users" up-watch-delay="500">
            <div class="input-group">
                <input aria-label="Search" class="form-control" name="search" placeholder="{{ trans('Filter') }}..." type="text"
                    value="{{ Request::get('search') }}">

                <button class="btn-solid theme-secondary" type="submit"><span class="fa fa-search"></span></button>

            </div>
        </form>

    </div>

    <div class="mt-4 row row-cards gap-3">
        @if ($users)
            @foreach ($users as $user)
                @include('users.user')
            @endforeach
            {!! $users->render() !!}
        @else
            {{ trans('There is nothing here...yet!') }}
        @endif
    </div>

@endsection
