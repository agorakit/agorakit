<div class="form-group">
    {!! Form::label('name', trans('Title')) !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required']) !!}
</div>

<div class="form-group">
    @if (isset($group) && $group->exists)
        {!! Form::label('body', trans('Description')) !!}
        {!! Form::textarea('body', null, [
            'class' => 'form-control wysiwyg',
            'data-mention-files' => route('groups.files.mention', $group),
            'data-mention-discussions' => route('groups.discussions.mention', $group),
            'data-mention-users' => route('groups.users.mention', $group),
        ]) !!}
    @else
        {!! Form::label('body', trans('Description')) !!}
        {!! Form::textarea('body', null, [
            'class' => 'form-control wysiwyg',
        ]) !!}
    @endif
</div>

<div class="form-group">
    <label for="file">{{ trans('Cover picture') }}</label><br />
    <input class="form-control-file" id="file" name="cover" title="{{ trans('Select one file') }}" type="file">
</div>

<div class="form-group">
    <label>{{ trans('Visibility') }}</label>
    <div class="small-help">
        <i class="fas fa-info-circle"></i>
        {{ trans('You can make this element public even if your group is private. In this case everyone will be able to see this element without being member.') }}
    </div>
    <div class="form-field">
        <div class="switch">
            <input @if (isset($calendarevent) && $calendarevent->isPublic()) checked=checked @endif id="is-public"
                name="visibility" role="switch" switch type="checkbox">
        </div>
        <label for="is-public">{{ trans('Public') }}</label>
    </div>
</div>

@include('partials.tags_input')

<div class="form-group">
    @include('partials.location_input')
</div>

<div class="form-group">
    {!! Form::label('start_date', trans('Start date')) !!}
    {!! Form::date('start_date', $calendarevent->start->format('Y-m-d'), ['class' => 'form-control']) !!}
</div>

<div class="form-group">
    {!! Form::label('start_time', trans('Start time')) !!}
    {!! Form::time('start_time', $calendarevent->start->format('H:i'), ['class' => 'form-control', 'required']) !!}
</div>

<div class="form-group">
    {!! Form::label('stop_time', trans('Stop time')) !!}
    @if (isset($calendarevent->stop))
        {!! Form::time('stop_time', $calendarevent->stop->format('H:i'), ['class' => 'form-control', 'required']) !!}
    @else
        {!! Form::time('stop_time', null, ['class' => 'form-control']) !!}
    @endif
</div>

<div class="form-group">
    {!! Form::label('stop_date', trans('Stop date')) !!}
    @if (isset($calendarevent->stop) && $calendarevent->stop->format('Y-m-d') != $calendarevent->start->format('Y-m-d'))
        {!! Form::date('stop_date', $calendarevent->stop->format('Y-m-d'), ['class' => 'form-control']) !!}
    @else
        {!! Form::date('stop_date', null, ['class' => 'form-control']) !!}
    @endif
</div>

<div class="form-group">
    {!! Form::label('registration_closes_at', trans('Registration closes at')) !!}
    {!! Form::date(
        'registration_closes_at',
        $calendarevent->hasRegistrationClosesAt() ? $calendarevent->registration_closes_at->format('Y-m-d') : null,
        ['class' => 'form-control'],
    ) !!}
</div>
