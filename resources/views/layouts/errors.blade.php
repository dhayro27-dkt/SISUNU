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

    <title>U.N.U. | Admisión</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss'])
</head>

<body data-theme="default" data-layout="fluid" data-sidebar-position="left" data-sidebar-layout="default">
    @yield('content')
    @vite(['resources/js/app.js'])
</body>

</html>