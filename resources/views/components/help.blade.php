@props(['title'])

<div>
    @if ($title)
    <h3>{{$title}}</h3>
    @endif
    {{$slot}}
</div>