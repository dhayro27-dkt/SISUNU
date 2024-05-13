@extends('layouts.admin')

@section('content')
    <statistics-applicants :type="{{ $type }}"></statistics-applicants>
@endsection

