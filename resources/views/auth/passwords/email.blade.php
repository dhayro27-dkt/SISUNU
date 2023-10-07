@extends('layouts.authenticate')

@section('content')
    <div class="text-center mt-4">
        <h1 class="h2">Restablecer contraseña</h1>
        <p class="lead">
            Ingresa tu correo para recuperar tu contraseña
        </p>
    </div>

    <div class="card">
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <div class="alert-message">
                        {{ session('status') }}
                    </div>
                </div>
            @endif
            
            <div class="mt-2">
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mt-2 mb-3">
                        <a href="{{ route('login') }}">Iniciar sesión</a>
                    </div>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-lg btn-primary">Continuar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
