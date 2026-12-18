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
        <div class="container mt-md-4 p-md-4 p-2">
             @if (Context::isGroup())
        @include('partials.tabs.groups')
    @endif
    @if (Context::isOverview())
        @include('partials.tabs.overview')
    @endif
    @if (Context::isUser())
        @include('partials.tabs.users')
    @endif
            <main up-main="overlay">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.footer')

</body>

</html>
