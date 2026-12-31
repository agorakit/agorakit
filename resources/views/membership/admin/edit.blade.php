@extends('app')

@section('content')
    <h1>{{ trans('Edit') }} {{ $membership->user->name }} in "{{ $group->name }}"</h1>

    {!! Form::open(['action' => ['GroupMembershipAdminController@update', $group, $membership]]) !!}

    <strong>{{ trans('Notifications') }}</strong>

    <div class="form-group">
        {!! Form::select(
            'notifications',
            [
                'instantly' => trans('As soon as possible'),
                'hourly' => trans('Every hour'),
                'daily' => trans('Every day'),
                'weekly' => trans('Every week'),
                'biweekly' => trans('Every two weeks'),
                'monthly' => trans('Every month'),
                'never' => trans('Never'),
            ],
            $interval,
            ['class' => 'form-control'],
        ) !!}
    </div>

    @can('manage-membership', $group)
        <strong>{{ trans('Status') }}</strong>
        <div class="form-group">

            {!! Form::select(
                'membership_level',
                [
                    \App\Enums\MembershipLevel::ADMIN->value => trans('administrator'),
                    \App\Enums\MembershipLevel::MEMBER->value => trans('member'),
                    \App\Enums\MembershipLevel::INVITED->value => trans('invited'),
                    \App\Enums\MembershipLevel::CANDIDATE->value => trans('candidate'),
                    \App\Enums\MembershipLevel::REMOVED->value => trans('removed'),
                    \App\Enums\MembershipLevel::DECLINED->value => trans('declined'),
                    \App\Enums\MembershipLevel::BLACKLISTED->value => trans('blacklisted'),
                ],
                $membership->membership->value,
                ['class' => 'form-control'],
            ) !!}
        </div>
    @endcan

    <div class="form-group">
        {!! Form::submit(trans('Save'), ['class' => 'btn btn-primary']) !!}
    </div>

    {!! Form::close() !!}
@endsection
