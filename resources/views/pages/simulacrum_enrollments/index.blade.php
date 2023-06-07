@extends('layouts.admin')

@section('content')
    <simulacrum-enrollments-participants :process="{{ $process }}"></simulacrum-enrollments-participants>
@endsection
