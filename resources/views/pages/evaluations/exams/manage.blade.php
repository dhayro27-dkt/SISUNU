@extends('layouts.admin')

@section('content')
    <evaluation-exams-manage :exam="{{ $exam }}"></evaluation-exams-manage>
@endsection
