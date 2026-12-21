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

        <div class="container mt-md-4 p-md-4 p-2">
            @unless (request()->get('embed'))
                @include('partials.navigation.main')

                <h1>
                    @auth
                        @if (Context::isGroup() || Context::isOverview())
                            @include('partials.navigation.context')
                        @endif

                        @if (Context::isUser())
                            {{ $user->name }} <em>({{ '@' . $user->username }})</em>
                        @endif
                    @else
                        {{ setting('name') }}
                    @endauth
                </h1>

                <div>
                    @if (Context::isGroup())
                        @include('partials.tabs.groups')
                    @endif
                    @if (Context::isOverview())
                        @include('partials.tabs.overview')
                    @endif
                    @if (Context::isUser())
                        @include('partials.tabs.users')
                    @endif
                </div>

            @endunless
            <main up-main="overlay">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.footer')

</body>

</html>
