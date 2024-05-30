@extends('layouts.reports')

@section('title', 'Reporte por tipos de colegio')

@section('styles')
    <style>
        @page {
            size: 22cm 32cm;
            margin: 1cm 1cm 1cm 1cm;
        }
        .contenido{
            width: 21cm !important;
        }
    </style>
@endsection

@section('content')
    <statistics-convocatories-school-type :type="'{{ $type }}'" :c_id="{{ $c_id }}"></statistics-convocatories-school-type>
@endsection