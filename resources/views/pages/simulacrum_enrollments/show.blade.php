@extends('layouts.admin')

@section('content')
    <enrollments-participants-show :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}"></enrollments-participants-show>
@endsection
