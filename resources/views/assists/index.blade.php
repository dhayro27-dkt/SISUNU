<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Inscripcion</title>
    <link rel="shortcut icon" href="/img/logo-unu.png" />
    @vite(['resources/sass/main_assist.scss'])
</head>
<body>
    {{-- <button id="active-fullscreen">Activar Pantalla Completa</button> --}}
    <div id="app"></div>
    @vite(['resources/js/assists/main_assist.js'])

    {{-- <script>
        const botonAlternar = document.getElementById('active-fullscreen');

        botonAlternar.addEventListener('click', () => {
            if (document.fullscreenElement || document.mozFullScreenElement || document.webkitFullscreenElement || document.msFullscreenElement) {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            } else {
                const elemento = document.documentElement;
                if (elemento.requestFullscreen) {
                    elemento.requestFullscreen();
                } else if (elemento.mozRequestFullScreen) {
                    elemento.mozRequestFullScreen();
                } else if (elemento.webkitRequestFullscreen) {
                    elemento.webkitRequestFullscreen();
                } else if (elemento.msRequestFullscreen) {
                    elemento.msRequestFullscreen();
                }
            }
        });
    </script> --}}
</body>
</html>
