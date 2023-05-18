@extends('layouts.admin')

@section('content')
    <enrollments-postulants :process="{{ $process }}"></enrollments-postulants>
@endsection
