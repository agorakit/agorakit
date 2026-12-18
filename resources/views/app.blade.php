<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta content="width=device-width, initial-scale=1" name=viewport>

    @include('partials.header')
</head>

<body>

    <div up-main>

        <div class="sticky-messages">
            @include('partials.errors')
        </div>


        @include('partials.navigation.main')


        <div class="container md:mt-4 md:p-4 p-2">

            <h1 class="mb-8">
                @if (Context::isGroup())
                    {{ $group->name }}
                    <small class="fs-xl fg-secondary">
                        @if ($group->isOpen())
                            <i class="fa fa-lock-open" title="{{ trans('Public group') }}"></i>
                        @elseif ($group->isClosed())
                            <i class="fa fa-lock" title="{{ trans('Closed group') }}"></i>
                        @else
                            <i class="fa fa-eye-slash" title="{{ trans('Secret group') }}"></i>
                        @endif
                    </small>
                @endif

                @if (Context::isOverview())
                    {{ trans('Overview') }}
                @endif
            </h1>



            @if (Context::isGroup())
                @include('partials.tabs.groups')
            @endif
            @if (Context::isOverview())
                @include('partials.tabs.overview')
            @endif
            @if (Context::isUser())
                @include('partials.tabs.users')
            @endif


            <main up-main="overlay" class="mt-8">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.footer')

</body>

</html>
