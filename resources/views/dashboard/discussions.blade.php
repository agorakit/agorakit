@extends('app')

@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between">
        <div>
            <a class="btn-solid theme-primary" href="{{ route('discussions.create') }}">
                {{ trans('Start a new discussion') }}
            </a>
        </div>

    </div>

    <div class="mt-4" up-poll>
        @forelse($discussions as $discussion)
            @include('discussions.discussion')
        @empty
            {{ trans('There is nothing here...yet!') }}
        @endforelse
        {!! $discussions->render() !!}
    </div>

    <div class="mt-16 fg-secondary">
        <a class="btn-solid theme-secondary" href="{{ route('discussions.feed') }}"><i class="fas fa-rss"></i> RSS</a>
    </div>
@endsection
