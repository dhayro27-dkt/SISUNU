<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Inscriciones">
    <meta name="author" content="AdmisionUnu">
    <meta name="keywords" content="admision, admision unu, admisionunu, unu, ogad, diad">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="/img/logo-unu.png" />

    <link rel="canonical" href="" />

    <title>Blank Page | Admisión U.N.U.</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss'])

    <style>
        body {
            opacity: 0;
        }
    </style>

    @yield('styles')
</head>

<body data-theme="default" data-layout="fluid" data-sidebar-position="left" data-sidebar-layout="default">
    <div class="wrapper" id="app">

        @include('layouts.partials.sidebar')

        <div class="main">
            @include('layouts.partials.header')

            <main class="content">
                <div class="container-fluid p-0">

                    @yield('content')

                </div>
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

    @vite(['resources/js/app.js'])

    <script>
        function fullscreen(event){
            event.preventDefault();
            const isFullscreen = !!document.fullscreenElement;

            isFullscreen ? document.exitFullscreen() : document.body.requestFullscreen();
            // alert('ingreso!');
        }

        if (global === undefined) {
            var global = window;
        }
    </script>

    @yield('script')
</body>

</html>
