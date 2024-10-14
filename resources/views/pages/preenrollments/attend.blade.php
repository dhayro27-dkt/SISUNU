@extends('layouts.admin')

@section('content')
    <pre-enrollments-postulants-attend :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}"></pre-enrollments-postulants-attend>
@endsection
