<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta content="width=device-width, initial-scale=1" name=viewport>

    @include('partials.header')
</head>

<body>


        @include('partials.sidebar')

    <main up-main id="main">

        <div class="sticky-messages">
            @include('partials.errors')
        </div>

        <div class="container mt-md-4 p-md-4 p-2">
            @unless (request()->get('embed'))
                @include('partials.navigation.main')
            @endunless
            <main up-main="overlay">
                @yield('content')
            </main>
        </div>
    </main>

    @include('partials.footer')

</body>

</html>
