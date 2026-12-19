@extends('dialog')

@section('content')


  <h1>{{ trans('Leaving the group called') }} <em>{{$group->name}}</em> ?</h1>


  <p>
    {{ trans('We are sad to see you go... confirm that you want to leave this group. You won\'t receive notifications anymore.') }}
  </p>



  {!! Form::open(array('action' => ['GroupMembershipController@destroy', $group])) !!}

  <div class="d-flex justify-content-end">
    <a class="btn-link me-4" href="{{route('groups.show', $group)}}">{{ trans('Cancel') }}</a>
    {!! Form::submit(trans('Leave this group'), ['class' => 'btn-solid theme-primary']) !!}
  </div>


  {!! Form::close() !!}

</div>

@endsection
