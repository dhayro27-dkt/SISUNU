@extends('layouts.reports')

@section('title', 'Reporte por sexo')

@section('styles')
    <style>
        @page {
            size: 21cm 29.7cm;
            margin: 1cm 1cm 1cm 1cm;
        }
        .contenido{
            width: 21cm !important;
        }
    </style>
@endsection

@section('content')
    <statistics-processes-sex :type="'{{ $type }}'" :p_id="{{ $p_id }}"></statistics-processes-sex>
@endsection