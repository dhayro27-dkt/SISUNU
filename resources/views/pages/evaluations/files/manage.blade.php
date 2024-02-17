@extends('layouts.admin')

@section('content')
    <evaluation-files-manage :evaluation_file="{{ $evaluation_file }}"></evaluation-files-manage>
@endsection
