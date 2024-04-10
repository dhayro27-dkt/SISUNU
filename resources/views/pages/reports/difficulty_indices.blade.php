@extends('layouts.reports')

@section('title', 'Indice de dificultad del examen')

@section('content')
    <difficulty-index-exam :code_exam="'{{ $code }}'"></difficulty-index-exam>
@endsection