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
    <statistics-modalities-school-type :type="'{{ $type }}'" :cm_id="{{ $cm_id }}"></statistics-modalities-school-type>
@endsection