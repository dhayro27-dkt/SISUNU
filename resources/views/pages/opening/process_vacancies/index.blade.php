@extends('layouts.admin')

@section('content')
    <opening-processes-vacancies :process="{{ $process }}"></opening-processes-vacancies>
@endsection
