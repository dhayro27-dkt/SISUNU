@extends('layouts.admin')

@section('content')
    <opening-convocatories-statistics :convocatory="{{ $convocatory }}"></opening-convocatories-statistics>
@endsection
