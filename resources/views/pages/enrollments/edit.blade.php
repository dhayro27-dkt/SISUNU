@extends('layouts.admin')

@section('content')
    <enrollments-postulants-edit :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}" :state="{{ $state }}"></enrollments-postulants-edit>
@endsection
