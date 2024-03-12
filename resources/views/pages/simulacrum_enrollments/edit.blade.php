@extends('layouts.admin')

@section('content')
    <simulacrum-enrollments-participants-edit :enrollment_id="{{ $id }}" :convocatory="{{ $convocatory }}"></simulacrum-enrollments-participants-edit>
@endsection
