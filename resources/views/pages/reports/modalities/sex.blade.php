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
    <statistics-modalities-sex :type="'{{ $type }}'" :cm_id="{{ $cm_id }}"></statistics-modalities-sex>
@endsection