<nav class="navbar md:navbar-expand bg-1">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('index') }}">
         @if (Storage::exists('public/logo/favicon.png'))
            <img src="{{ asset('storage/logo/favicon.png') }}" width="40" height="40"/>
        @else
            <img src="/images/logo-white.svg" width="40" height="40"/>
        @endif
        {{setting('name')}}
    </a>
    <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" aria-hidden="true"></span>
    </button>
    <dialog class="drawer drawer-end" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
      <div class="drawer-header">
        <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
      </div>
      <div class="drawer-body mb-2 md:mb-0">
        <ul class="nav navbar-nav me-auto">
          <li class="nav-item">
            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                {{ trans('Your groups') }}
            </button>
             <div class="menu">
                @forelse (Auth::user()->groups()->orderBy('name')->get() as $group)
                        <a up-target="body" class="menu-item" href="{{ route('groups.show', $group)}}">{{$group->name}}</a>
                    @empty
                        <a class="menu-item" href="{{ route('index')}}">{{ trans('Please join a group') }}</a>
                    @endforelse
                    <hr class="menu-divider">
                     <a up-target="body" class="menu-item" href="{{ route('groups.create') }}">
                        {{ trans('Create a new group') }}
                    </a>
             
            </div>
          </li>
    
          <li class="nav-item">
            <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
              {{ trans('Overview')}}
            </button>
            <div class="menu">
              <a  class="menu-item" href="{{ route('groups.index') }}">
                        <i class="fa fa-layer-group"></i> {{trans('All groups')}}
                    </a>

                    <a  up-cache="false" class="menu-item" href="{{ route('discussions') }}">
                        <i class="fa fa-comments-o"></i> {{trans('Discussions')}}
                    </a>

                    <a class="menu-item" href="{{ route('calendar') }}">
                        <i class="fa fa-calendar"></i> {{trans('Calendar')}}
                    </a>

                    <a  class="menu-item" href="{{ route('tags.index') }}">
                        <i class="fa fa-tag"></i> {{trans('Tags')}}
                    </a>

                    <a class="menu-item" href="{{ route('map') }}">
                        <i class="fa fa-map-marker"></i> {{trans('Map')}}
                    </a>
                    <a  class="menu-item" href="{{ route('files') }}">
                        <i class="fa fa-files-o"></i> {{trans('Files')}}
                    </a>

                    <a class="menu-item" href="{{ route('users') }}">
                        <i class="fa fa-users"></i> {{trans('Users')}}
                    </a>
            </div>
          </li>

          <li class="nav-item">
                <a class="menu-item" href="{{ route('pages.help') }}">
                    {{trans('Help')}}
                </a>
            </li>
        
            
 <!-- locales -->
            @if(\Config::has('app.locales'))
                <li class="nav-item">
                    <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
              {{ strtoupper(app()->getLocale()) }}
            </button>
                   <div class="menu">
                    
                        @foreach(\Config::get('app.locales') as $locale)
                            @if($locale !== app()->getLocale())
                                <a class="menu-item" href="{{Request::url()}}?force_locale={{$locale}}">
                                    {{ strtoupper($locale) }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </li>
            @endif




            <!-- User profile -->
            <li class="nav-item">
               <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                    <span class="avatar"><img src="{{route('users.cover', [Auth::user(), 'small'])}}" class="rounded-circle" style="width:24px; height:24px"/></span> {{ Auth::user()->name }} <span class="caret"></span>
               </button>

                <div class="menu" role="menu">
                    <a class="menu-item" href="{{route('users.show', Auth::user())}}"><i class="fa fa-btn fa-user"></i> {{ trans('messages.profile') }}</a>
                    <a class="menu-item" href="{{route('users.edit', Auth::user())}}"><i class="fa fa-btn fa-edit"></i> {{ trans('messages.edit_my_profile') }}</a>

                    <a class="menu-item" href="{{ url('/logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fa fa-btn fa-sign-out"></i> {{ trans('messages.logout') }}
                    </a>

                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                        @csrf
                        @honeypot
                    </form>


                    <!-- Admin -->
                    @if (Auth::user()->isAdmin())
                        <div class="menu-divider"></div>
                        <h6 class="menu-header">Admin</h6>

                        <a class="menu-item" href="{{ url('/admin/settings') }}">
                            <i class="fa fa-cog"></i> Settings
                        </a>

                        <a class="menu-item" href="{{ url('/admin/user') }}">
                            <i class="fa fa-users"></i> Users
                        </a>

                        <a class="menu-item" href="{{ url('/admin/groupadmins') }}">
                            <i class="fa fa-users"></i> Group admins
                        </a>

                        <a class="menu-item" href="{{ url('/admin/undo') }}">
                            <i class="fa fa-trash"></i> Recover content
                        </a>

                        <a class="menu-item" href="{{ action('Admin\InsightsController@index') }}">
                            <i class="fa fa-line-chart"></i> {{ trans('messages.insights') }}
                        </a>

                        <a class="menu-item" href="{{ url('/admin/logs') }}">
                            <i class="fa fa-keyboard-o"></i> Logs
                        </a>
                    @endif

                </div>

            </li>


        </ul>
        <form class="hstack gap-2" role="search" action="{{route('search')}}">
          <input class="form-control" type="search" placeholder="{{trans('Search')}}" aria-label="Search" name="query"/>
          <button class="btn-solid btn-icon theme-secondary" type="submit">
            <span class="fa fa-search"></span>
          </button>
        </form>



      </div>
    </dialog>
  </div>
</nav>



<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <a up-follow up-cache="false" class="navbar-brand" href="{{ route('index') }}">
        @if (Storage::exists('public/logo/favicon.png'))
            <img src="{{{ asset('storage/logo/favicon.png') }}}" width="40" height="40"/>
        @else
            <img src="/images/logo-white.svg" width="40" height="40"/>
        @endif
        <span class="ml-1 d-lg-none d-xl-inline">{{setting('name')}}</span>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#agorakit_navbar" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="agorakit_navbar">

        <div class="navbar-nav mr-auto">

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-cubes"></i>   {{ trans('messages.your_groups') }}
                </a>
                <div class="dropdown-menu">

                    <a up-target="body" class="dropdown-item" class="dropdown-item" href="{{ route('groups.index') }}">
                        {{trans('messages.my_groups')}}
                    </a>

                    <div class="dropdown-divider"></div>



                    @forelse (Auth::user()->groups()->orderBy('name')->get() as $group)
                        <a up-target="body" class="dropdown-item" href="{{ route('groups.show', $group)}}">{{$group->name}}</a>
                    @empty
                        <a class="dropdown-item" href="{{ route('index')}}">{{ trans('membership.not_subscribed_to_group_yet') }}</a>
                    @endforelse

                    <div class="dropdown-divider"></div>

                    <a up-target="body" class="dropdown-item" href="{{ route('groups.create') }}">
                        <i class="fa fa-plus-circle"></i> {{ trans('group.create_a_group_button') }}
                    </a>
                </div>
            </div>


            <!-- Overview -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-asterisk"></i>   @lang('Overview')
                </a>
                <div class="dropdown-menu">


                    <a up-target="body" class="dropdown-item" class="dropdown-item" href="{{ route('groups.index') }}">
                        <i class="fa fa-layer-group"></i> {{trans('messages.all_groups')}}
                    </a>

                    <a up-target="body" up-cache="false" class="dropdown-item" href="{{ route('discussions') }}">
                        <i class="fa fa-comments-o"></i> {{trans('messages.discussions')}}
                    </a>

                    <a up-target="body" class="dropdown-item" href="{{ route('calendar') }}">
                        <i class="fa fa-calendar"></i> {{trans('messages.agenda')}}
                    </a>

                    <a up-target="body" class="dropdown-item" href="{{ route('tags.index') }}">
                        <i class="fa fa-tag"></i> {{trans('Tags')}}
                    </a>

                    <a class="dropdown-item" href="{{ action('MapController@index') }}">
                        <i class="fa fa-map-marker"></i> {{trans('messages.map')}}
                    </a>
                    <a up-target="body" class="dropdown-item" href="{{ action('FileController@index') }}">
                        <i class="fa fa-files-o"></i> {{trans('messages.files')}}
                    </a>

                    <a up-target="body" class="dropdown-item" href="{{ action('UserController@index') }}">
                        <i class="fa fa-users"></i> {{trans('messages.users_list')}}
                    </a>

                </div>
            </div>





            <div class="nav-item">

            </div>

            <div class="nav-item">

            </div>





            <div class="nav-item dropdown">

                <div class="dropdown-menu">

                </div>
            </div>

            <div class="nav-item">
                <a class="nav-link" href="{{ action('PageController@help') }}">
                    <i class="fa fa-info-circle"></i>
                    {{trans('messages.help')}}
                </a>
            </div>

        </div>









        <div class="navbar-nav ml-auto">


            <!-- search-->
            <form up-target="body" class="form-inline my-2 my-lg-0" role="search" action="{{url('search')}}" method="get">
                <div class="input-group">
                    <input class="form-control form-control-sm" type="text" name="query"  placeholder="{{trans('messages.search')}}..." aria-label="Search">

                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary btn-sm my-2 my-sm-0" type="submit"><span class="fa fa-search"></span></button>
                    </div>
                </div>
            </form>



            <!-- Notifications -->
            @if (isset($notifications))
                <div class="dropdown nav-item">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        @foreach($notifications as $notification)

                            <a class="dropdown-item">
                                @if ($notification->type == 'App\Notifications\GroupCreated')
                                    @include('notifications.group_created')
                                @endif

                                @if ($notification->type == 'App\Notifications\MentionedUser')
                                    @include('notifications.mentioned_user')
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif


            <!-- locales -->
            @if(\Config::has('app.locales'))
                <div class="dropdown nav-item">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-language"></i> {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        @foreach(\Config::get('app.locales') as $locale)
                            @if($locale !== app()->getLocale())
                                <a up-target="body" class="dropdown-item" href="{{Request::url()}}?force_locale={{$locale}}">
                                    {{ strtoupper($locale) }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif




            <!-- User profile -->
            <div class="dropdown nav-item">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                    <span class="avatar"><img src="{{route('users.cover', [Auth::user(), 'small'])}}" class="rounded-circle" style="width:24px; height:24px"/></span> {{ Auth::user()->name }} <span class="caret"></span>
                </a>

                <div class="dropdown-menu dropdown-menu-right" role="menu">
                    <a up-target="body" class="dropdown-item" href="{{route('users.show', Auth::user())}}"><i class="fa fa-btn fa-user"></i> {{ trans('messages.profile') }}</a>
                    <a up-target="body" class="dropdown-item" href="{{route('users.edit', Auth::user())}}"><i class="fa fa-btn fa-edit"></i> {{ trans('messages.edit_my_profile') }}</a>

                    <a class="dropdown-item" href="{{ url('/logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fa fa-btn fa-sign-out"></i> {{ trans('messages.logout') }}
                    </a>

                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                        @csrf
                        @honeypot
                    </form>


                    <!-- Admin -->
                    @if (Auth::user()->isAdmin())
                        <div class="dropdown-divider"></div>
                        <h6 class="dropdown-header">Admin</h6>

                        <a up-target="body" class="dropdown-item" href="{{ url('/admin/settings') }}">
                            <i class="fa fa-cog"></i> Settings
                        </a>

                        <a class="dropdown-item" href="{{ url('/admin/user') }}">
                            <i class="fa fa-users"></i> Users
                        </a>

                        <a class="dropdown-item" href="{{ url('/admin/groupadmins') }}">
                            <i class="fa fa-users"></i> Group admins
                        </a>

                        <a class="dropdown-item" href="{{ url('/admin/undo') }}">
                            <i class="fa fa-trash"></i> Recover content
                        </a>

                        <a class="dropdown-item" href="{{ action('Admin\InsightsController@index') }}">
                            <i class="fa fa-line-chart"></i> {{ trans('messages.insights') }}
                        </a>

                        <a class="dropdown-item" href="{{ url('/admin/logs') }}">
                            <i class="fa fa-keyboard-o"></i> Logs
                        </a>
                    @endif

                </div>

            </div>


        </div>

    </div>


</nav>