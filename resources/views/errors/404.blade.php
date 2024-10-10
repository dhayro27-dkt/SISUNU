@extends('layouts.errors')

@section('content')
    <main class="d-flex w-100 h-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">

                        <div class="text-center">
                            <h1 class="display-1 font-weight-bold">404</h1>
                            <p class="h1">Página no encontrada</p>
                            <p class="h2 font-weight-normal mt-3 mb-4">
                                La página que está buscando podría haber sido eliminada.
                            </p>
                            <a href="http://portal.unu.edu.pe/admision/index.php" class="btn btn-primary btn-lg">
                                Ir a la página oficial
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection