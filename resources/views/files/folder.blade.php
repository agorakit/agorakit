@extends('app')

@section('content')
@include('partials.datatables')

        <h2>{{trans('Files in this group')}}

            @can('create-file', $group)
                <a class="btn-solid theme-primary btn-xs" href="{{ route('groups.files.create', $group ) }}">
                    <i class="fa fa-plus"></i>
                    {{trans('Upload file')}}
                </a>
            @endcan

        </h2>


            <table class="table table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th>{{trans('Name')}}</th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse( $files as $file )
                        <td>
                            <a  href="{{ route('groups.files.show', [$group, $file]) }}"><img alt="" src="{{ route('groups.files.thumbnail', [$group, $file]) }}"/></a>
                        </td>

                        <td>
                            <div class="ellipsis" style="max-width: 30em">
                                <a  href="{{ route('groups.files.show', [$group, $file]) }}">{{ $file->name }}</a>
                            </div>
                        </td>



                        <td>
                            @can('edit', $file)
                                <a class="btn-solid theme-primary btn-xs" href="{{ route('groups.files.edit', [$group, $file]) }}"><i class="fa fa-edit"></i>
                                    {{trans('Edit')}}</a>
                                @endcan

                                @can('delete', $file)
                                    <a class="btn-solid theme-warning btn-xs" href="{{ route('groups.files.deleteconfirm', [$group, $file]) }}"><i class="fa fa-trash"></i>
                                        {{trans('Delete')}}</a>
                                    @endcan

                                </td>

                                <td>
                                    @unless (is_null ($file->user))
                                        <a  href="{{ route('users.show', $file->user) }}">{{ $file->user->name }}</a>
                                    @endunless
                                </td>

                                <td>
                                    {{ $file->created_at }}
                                </td>
                            </tr>

                        @empty
                            {{trans('There is nothing here...yet!')}}
                        @endforelse

                    </tbody>
                </table>




            </div>


        @endsection
