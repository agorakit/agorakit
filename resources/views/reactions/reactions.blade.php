<div id="reactions-{{ $model->modelName }}-{{ $model->id }}">

    <div class="d-flex flex-wrap align-items-center gap-2">
        @foreach (App\Reaction::summary($model) as $emoji => $reaction)
            @can('react', $model)
                <a class="btn btn-sm btn-pill @if ($reaction['mine']) border-primary @endif" href="{{ $reaction['url'] }}"
                    title="{{ $reaction['names'] }}"
                    up-target="#reactions-{{ $model->modelName }}-{{ $model->id }}">
                    <span class="fs-3">{{ $emoji }}</span>
                    <span class="text-secondary ms-1">{{ $reaction['count'] }}</span>
                </a>
            @else
                <span class="btn btn-sm btn-pill cursor-default" title="{{ $reaction['names'] }}">
                    <span class="fs-3">{{ $emoji }}</span>
                    <span class="text-secondary ms-1">{{ $reaction['count'] }}</span>
                </span>
            @endcan
        @endforeach

        @can('react', $model)
            <div class="dropdown">
                <a data-bs-toggle="dropdown" type="button" aria-haspopup="true" aria-expanded="false">
                    <img alt="{{ trans('Add a reaction') }}" class="reaction opacity-50" src="{{ asset('/images/reactions/reaction.svg') }}"
                        title="{{ trans('Add a reaction') }}" />
                </a>

                <div class="dropdown-menu dropdown-menu-left p-2">

                    @foreach (array_chunk(App\Reaction::suggestions(), 8) as $suggestions)
                        <div class="d-flex gap-1 mb-1">
                            @foreach ($suggestions as $emoji)
                                <a class="btn btn-sm btn-icon btn-ghost-secondary fs-2"
                                    href="{{ route('reaction.react', ['model' => $model->modelName, 'id' => $model->id, 'reaction' => $emoji]) }}"
                                    up-target="#reactions-{{ $model->modelName }}-{{ $model->id }}">{{ $emoji }}</a>
                            @endforeach
                        </div>
                    @endforeach

                    <form class="input-group mt-2" method="post"
                        action="{{ route('reaction.store', ['model' => $model->modelName, 'id' => $model->id]) }}"
                        up-target="#reactions-{{ $model->modelName }}-{{ $model->id }}">
                        @csrf
                        <input class="form-control" name="reaction" type="text" maxlength="20" autocomplete="off" required
                            aria-label="{{ trans('Any other emoji') }}" placeholder="{{ trans('Any other emoji') }}" />
                        <button class="btn btn-primary" type="submit">{{ trans('Add') }}</button>
                    </form>
                </div>
            </div>
        @endcan

    </div>
</div>
