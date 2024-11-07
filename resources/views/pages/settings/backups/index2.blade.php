@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="row">
        <section class="mantenaince">
            <div class="d-sm-flex justify-content-between">
                <h3>Copias de seguridad</h3>
                <nav style="--bs-breadcrumb-divider: '>'; font-size: 14px" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/home">Inicio</a></li>
                    <li class="breadcrumb-item">Registros</li>
                    <li class="breadcrumb-item active" aria-current="page">Copias de seguridad</li>
                    </ol>
                </nav>
            </div>
            <div class="row mt-4">
                <div class="col">
                    <a class="btn btn-primary" href="{{ route('backups.create') }}" onclick="event.preventDefault();
                    document.getElementById('create-backup-form').submit();">Crear</a>
                    <form id="create-backup-form" action="{{ route('backups.create') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
                <div class="col">
                </div>
            </div>
            <div class="mt-2">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">N°</th>
                            <th class="text-center">Nombre del Archivo</th>
                            <th class="text-center">Tamaño</th>
                            <th class="text-center">Fecha</th>
                            <th class="text-center">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($backups as $key => $backup)
                            <tr>
                                <td class="text-center">{{ ++$key }}</td>
                                <td class="text-center">{{ $backup['file_name'] }}</td>
                                <td class="text-center">{{ $backup['file_size'] }}</td>
                                <td class="text-center">{{ $backup['last_modified'] }}</td>
                                <td class="text-center">
                                    <a href="{{ route('backups.download', $backup['file_name']) }}" class="btn btn-primary btn-sm"  onclick="event.preventDefault();
                                    document.getElementById('create-download-{{$key}}').submit();">Descargar</a>
                                    <form id="create-download-{{$key}}" action="{{ route('backups.download', $backup['file_name']) }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    <a href="{{ route('backups.destroy', $backup['file_name']) }}" class="btn btn-danger btn-sm" onclick="event.preventDefault();
                                    document.getElementById('create-destroy-{{$key}}').submit();">Eliminar</a>
                                    <form id="create-destroy-{{$key}}" action="{{ route('backups.destroy', $backup['file_name']) }}" method="POST" class="d-none">
                                        @csrf
                                        <input type="hidden" name="_method" value="DELETE">
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection