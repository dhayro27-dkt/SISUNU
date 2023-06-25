@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="m-sm-4">
            <div class="text-center">
                <img src="img/logo-unu.png" alt="Charles Hall" class="img-fluid rounded-circle" width="100" height="100" />
            </div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Usuario</label>
                    <input id="username" type="text" class="form-control form-control-lg @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>
                    @error('username')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Contraseña</label>
                    <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" autocomplete="current-password"/>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    {{-- <small>
                        <a href="pages-reset-password.html">Olvidaste tu contraseña?</a>
                    </small> --}}
                </div>
                <div>
                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" name="remember" {{ old('remember') ? 'checked' : '' }}>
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

@endsection

@section('script')
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            var input = document.getElementById('username');
            input.focus();
        });
    </script>
@endsection