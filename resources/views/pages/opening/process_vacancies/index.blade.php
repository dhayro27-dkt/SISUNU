@extends('layouts.admin')

@section('content')
    <opening-processes-vacancies :process="{{ $process }}" :redistributed="{{ $redistributed }}"></opening-processes-vacancies>
@endsection
