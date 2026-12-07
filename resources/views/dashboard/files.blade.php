@extends('app')

@section('content')

    @if (Context::isOverview())
        @include('partials.navigation.visibility')
    @endif

    <div class="d-flex flex-wrap gap-2">
        @include('partials.tags_filter')
    </div>

    <div class="mt-4">
        @if ($files->count() > 0)
            @foreach ($files as $file)
                @include('files.file')
            @endforeach

            {{ $files->render() }}
        @else
            {{ trans('There is nothing here...yet!') }}
        @endif

    </div>

@endsection
