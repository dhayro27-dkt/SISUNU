<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/img/logo-unu.png" />
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
    @yield('styles')
    @vite(['resources/sass/main_index.scss'])
</head>
<body>
    <div id="app">
        @yield('content')
    </div>
    @vite(['resources/js/reports/main_index.js'])
    @yield('scripts')
</body>
</html>