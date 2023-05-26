@extends('layouts.admin')

@section('content')
    <enrollments-postulants-show :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}"></enrollments-postulants-show>
@endsection
