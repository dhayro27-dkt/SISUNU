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
    
                            <div class="card">
                                <div class="card-body">
                                    <div class="m-sm-4">
                                        <div class="text-center">
                                            <img src="img/logo-unu.png" alt="Charles Hall" class="img-fluid rounded-circle" width="100" height="100" />
                                        </div>
                                        <form action="{{route('home.index')}}">
                                            <div class="mb-3">
                                                <label class="form-label">Usuario</label>
                                                <input class="form-control form-control-lg" type="email" name="email" placeholder="" />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Contraseña</label>
                                                <input class="form-control form-control-lg" type="password" name="password" placeholder="" />
                                                {{-- <small>
                                                    <a href="pages-reset-password.html">Olvidaste tu contraseña?</a>
                                                </small> --}}
                                            </div>
                                            <div>
                                                <label class="form-check">
                                                    <input class="form-check-input" type="checkbox" value="remember-me" name="remember-me" checked>
                                                    <span class="form-check-label">
                                                        Recordarme
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="text-center mt-3">
                                                <button type="submit" class="btn btn-lg btn-primary">Iniciar sesión</button>
                                                <!-- <button type="submit" class="btn btn-lg btn-primary">Sign in</button> -->
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
    
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
