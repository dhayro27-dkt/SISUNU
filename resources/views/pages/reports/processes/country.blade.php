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
    <statistics-processes-country :type="'{{ $type }}'" :p_id="{{ $p_id }}"></statistics-processes-country>
@endsection