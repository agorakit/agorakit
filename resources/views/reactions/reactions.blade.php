@php($fragment = 'reactions-' . $model->modelName . '-' . $model->id)

<div id="{{ $fragment }}">

    <div class="d-flex flex-wrap align-items-center gap-2">
        @foreach ($model->reactions->loadMissing('user')->filter->user->groupBy('type') as $emoji => $reactions)
            @php($names = $reactions->pluck('user.name')->join(', '))
            @php($mine = Auth::check() && $reactions->contains('user_id', Auth::id()))

            @can('react', $model)
                <a class="reaction-emoji @if ($mine) active @endif"
                    href="{{ $mine ? route('reaction.unreact', ['model' => $model->modelName, 'id' => $model->id]) : route('reaction.react', ['model' => $model->modelName, 'id' => $model->id, 'reaction' => $emoji]) }}"
                    title="{{ $names }}" up-target="#{{ $fragment }}">{{ $emoji }} <span class="text-meta">{{ $reactions->count() }}</span></a>
            @else
                <span class="reaction-emoji" title="{{ $names }}">{{ $emoji }} <span class="text-meta">{{ $reactions->count() }}</span></span>
            @endcan
        @endforeach

        @can('react', $model)
            <div class="dropdown">
                <a data-bs-toggle="dropdown" type="button" aria-haspopup="true" aria-expanded="false">
                    <img alt="{{ trans('Add a reaction') }}" class="reaction opacity-50" src="{{ asset('/images/reactions/reaction.svg') }}"
                        title="{{ trans('Add a reaction') }}" />
                </a>

                <div class="dropdown-menu dropdown-menu-left reaction-menu p-2">

                    <div class="reaction-suggestions">
                        @foreach (App\Reaction::suggestions() as $emoji)
                            <a class="reaction-emoji"
                                href="{{ route('reaction.react', ['model' => $model->modelName, 'id' => $model->id, 'reaction' => $emoji]) }}"
                                up-target="#{{ $fragment }}">{{ $emoji }}</a>
                        @endforeach
                    </div>

                    <form class="d-flex gap-2 mt-2" method="post"
                        action="{{ route('reaction.store', ['model' => $model->modelName, 'id' => $model->id]) }}"
                        up-target="#{{ $fragment }}">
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
