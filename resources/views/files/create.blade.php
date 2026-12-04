@extends('dialog')

@section('content')
    <h1>{{ trans('Upload File') }}</h1>


    {!! Form::open([
        'url' => route('groups.files.create', ['group' => $group, 'parent_id' => $parent_id]),
        'files' => true,
    ]) !!}
    <div class="form-group mt-4 mb-4">
        <input id="file" name="file" title="{{ trans('Select one file') }}"
            type="file">
        <div class="small-help">
            <i class="fas fa-info-circle"></i>
            {{ trans('Maximum file size') }} {{ sizeForHumans(config('agorakit.max_file_size') * 1000) }}
        </div>
    </div>



    @include('partials.tags_input')



    <div class="flex justify-content-between align-items-center my-8">
        <input class="btn btn-primary" type="submit" value="{{ trans('Create') }}" />
        <a class="js-back" href="#" up-dismiss>{{ trans('Cancel') }}</a>
    </div>

    {!! Form::close() !!}
@endsection
