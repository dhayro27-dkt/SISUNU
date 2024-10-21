@extends('layouts.admin')

@section('content')
    <cepreunu-applicants-show :enrollment_id="{{ $cepreunu_enrollment_id }}" :convocatory="{{ $convocatory }}"></cepreunu-applicants-show>
@endsection
