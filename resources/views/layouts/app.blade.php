<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Icono -->
    <link rel="shortcut icon" href="/img/logo-unu.png" />

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <main class="d-flex w-100 h-100">
            <div class="container d-flex flex-column">
                <div class="row vh-100">
                    <div class="col-sm-10 col-md-8 col-lg-5 mx-auto d-table h-100">
                        <div class="d-table-cell align-middle">
    
                            <div class="text-center mt-4 mb-4">
                                <h1 class="h2">UNIVERSIDAD NACIONAL DE UCAYALI</h1>
                                <h3>
                                    DIRECCIÓN DE ADMISIÓN
                                </h3>
                            </div>
    
                            @yield('content')
    
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    @yield('script')
</body>
</html>
