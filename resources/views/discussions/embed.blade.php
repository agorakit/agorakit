<div class="card" style="max-width: 30rem;">
  <div class="card-body">
    <h5><i class="far fa-comment"></i> {{ $discussion->name }}</h5>
    <p>{{ summary($discussion->body) }}</p>
    <a  href="{{ route('groups.discussions.show', [$discussion->group, $discussion]) }}#unread" class="btn-solid theme-primary btn-sm">
      {{trans('Visit')}}
    </a>
  </div>
</div>
