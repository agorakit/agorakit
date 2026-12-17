<a class="tag" href="{{ route('tags.show', $tag) }}">
<span class="circle" style="background-color: {{ $tag->color }}"></span>
    {{ $tag->name }}
</a>
