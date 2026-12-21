<div class="mb-3 p-2 file-embed d-inline-block" up-expand>
<div class="d-flex gap-2">
<div>
<img alt="" src="{{ route('groups.files.thumbnail', [$file->group, $file]) }}"
style="width: 3rem; height: 3rem" class="rounded">
</div>
<div>
<div>
<a up-layer="new" up-history=false href="{{ route('groups.files.show', [$file->group, $file]) }}">
{{ $file->name }}
</a>
</div>
<div class="fg-secondary d-flex flex-wrap gap-2">

<div>
<i class="fa fa-user-circle"></i> {{ $file->user->name }}
</div>

<div>
<i class="fa fa-clock-o"></i> {{ $file->updated_at }}

</div>

<div>
@if ($file->isFile())
<i class="fa fa-database"></i> {{ sizeForHumans($file->filesize) }}
@endif
</div>

<div>
@if ($file->isLink())
<i class="fas fa-link"></i> {{ $file->path }}
@endif
</div>
</div>
</div>
</div>
</div>