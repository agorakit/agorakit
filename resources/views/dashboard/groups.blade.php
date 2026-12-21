@extends('app')

@section('content')
    @if (Context::isOverview())
        @include('partials.navigation.visibility')
    @endif

    <div class="d-flex justify-content-between mb-4 gap-2 flex-wrap">
        <form action="{{ route('groups.index') }}" class="form-inline" method="GET" role="search" up-autosubmit up-scroll="false"
            up-target=".groups" up-watch-delay="500">
            <div class="input-group">
                <input aria-label="Search" class="form-control" name="search" placeholder="{{ trans('Filter') }}..." type="text"
                    value="{{ Request::get('search') }}">

                <button class="btn-solid theme-secondary" type="submit"><span class="fa fa-search"></span></button>

            </div>
        </form>

        @can('create', \App\Group::class)
            <div>
                <a class="btn-solid theme-primary" href="{{ route('groups.create') }}">
                    {{ trans('Start a group') }}
                </a>
            </div>
        @endcan

    </div>

    <div class="groups">
        @if ($groups)
            {!! $groups->links() !!}
            <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 xl:row-cols-4 g-4">
                @foreach ($groups as $group)
                    @include('groups.group')
                @endforeach
            </div>
            {!! $groups->links() !!}
        @else
            <div class="alert alert theme-info" role="alert">
                {{ trans('There is nothing here...yet!') }}
            </div>
        @endif
    </div>

@endsection
