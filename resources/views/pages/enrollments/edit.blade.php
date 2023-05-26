@extends('layouts.admin')

@section('content')
    <enrollments-postulants-edit :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}"></enrollments-postulants-edit>
@endsection
