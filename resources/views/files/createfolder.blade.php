@extends('dialog')

@section('content')
    <h1>{{ trans('Create a folder') }}</h1>

    <p>{{ trans('Enter the name of the folder') }}</p>

    {!! Form::open(['url' => route('groups.files.createfolder', [$group, 'parent_id' => $parent])]) !!}

    <div class="form-group">
        <label for="name">{{ trans('Name') }}</label>
        <input class="form-control" name="name" type="text" value="{{ old('name') }}" />

    </div>

    <div class="d-flex justify-content-between">
        <input class="btn-solid theme-primary" type="submit" value="{{ trans('Create') }}" />
        <a class="js-back" href="#" up-dismiss>{{ trans('Cancel') }}</a>
    </div>

    {!! Form::close() !!}
@endsection
