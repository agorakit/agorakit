@extends('app')

@section('content')
    @if (Context::isOverview())
        @include('partials.navigation.visibility')
    @endif
    @include('partials.map')
@endsection
