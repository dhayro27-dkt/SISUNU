@extends('layouts.reports')

@section('title', 'Reporte por país')

@section('styles')
    <style>
        @page {
            size: 34.7cm 26cm;
            margin: 1cm 1cm 1cm 1cm;
        }
        .contenido{
            width: 34.7cm !important;
        }
    </style>
@endsection

@section('content')
    <statistics-modalities-country :type="'{{ $type }}'" :cm_id="{{ $cm_id }}"></statistics-modalities-country>
@endsection