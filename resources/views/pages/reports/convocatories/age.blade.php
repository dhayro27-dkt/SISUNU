@extends('layouts.reports')

@section('title', 'Reporte por edad')

@section('styles')
    <style>
        @page {
            size: 31cm 39.7cm;
            margin: 1cm 1cm 1cm 1cm;
        }
        .contenido{
            width: 31cm !important;
        }
    </style>
@endsection

@section('content')
    <statistics-convocatories-age :type="'{{ $type }}'" :c_id="{{ $c_id }}"></statistics-convocatories-age>
@endsection