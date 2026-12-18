@extends('dialog')

@section('content')

  <div class="tags-ui">

    @can('create-tag', $group)
      {!! Form::model($discussion, array('action' => ['DiscussionTagController@create', $discussion->group, $discussion], 'up-target' => '.tags-ui')) !!}
      <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="New tag" name="tag" required>
        <div class="input-group-append">
          <input type="submit" class="btn-solid theme-secondary" value="{{trans('Create')}}">
        </div>
      </div>
      {!! Form::close() !!}
    @endcan


    @if ($all_tags->count() > 0)
      {!! Form::model($discussion, array('action' => ['DiscussionTagController@update', $discussion->group, $discussion], 'up-target' => '.tags', 'up-layer' => 'page')) !!}

      @foreach ($all_tags as $tag)
        <div class="form-field mb-1">
          <input class="check" type="checkbox" name="tags[]" value="{{$tag->normalized}}" id="{{$tag->normalized}}"
          @if ($discussion_tags->contains($tag)) checked="checked"
          @endif>
          <label class=" badge" for="{{$tag->normalized}}" style="background-color : {{$tag->color}}; color: white; font-size: 1rem">
            {{$tag->name}}
          </label>
        </div>
      @endforeach
      <div class="mt-3">
        <div>
          {!! Form::submit(trans('Save'), ['class' => 'btn-solid theme-primary']) !!}
        </div>
      </div>

      {!! Form::close() !!}
    @endif


  </div>


@endsection
