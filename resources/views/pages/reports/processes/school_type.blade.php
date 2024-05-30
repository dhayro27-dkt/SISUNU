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
    <statistics-processes-school-type :type="'{{ $type }}'" :p_id="{{ $p_id }}"></statistics-processes-school-type>
@endsection