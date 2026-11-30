<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta content="width=device-width, initial-scale=1" name=viewport>

    @include('partials.header')
</head>

<body>

    @unless (request()->get('embed'))
        @include('partials.navigation.sidebar')
    @endunless
    <div id="main" up-main>

        <div class="sticky-messages">
            @include('partials.errors')
        </div>

        @unless (request()->get('embed'))
            @include('partials.navigation.main')
        @endunless

        <main up-main="overlay">
            @yield('content')
        </main>

    </div>

    @include('partials.footer')

</body>

</html>
