@extends('layouts.reports')

@section('title', 'Indice de dificultad del examen')

@section('styles')
    <style>
        @page {
            size: 50cm 32cm;
            margin: 2cm 1cm 1cm 2cm;
        }
      
        .contenido{
            width: 50cm !important;
        }
    </style>
@endsection

@section('content')
    <difficulty-index-exam :code_exam="'{{ $code }}'"></difficulty-index-exam>
@endsection