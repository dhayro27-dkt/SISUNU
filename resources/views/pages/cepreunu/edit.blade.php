@extends('layouts.admin')

@section('content')
    <cepreunu-applicants-edit :enrollment_id="{{ $cepreunu_enrollment_id }}" :convocatory="{{ $convocatory }}" :state="{{ $state }}"></cepreunu-applicants-edit>
@endsection
