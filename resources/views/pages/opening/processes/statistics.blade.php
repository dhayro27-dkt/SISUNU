@extends('layouts.admin')

@section('content')
    <opening-processes-statistics :process="{{ $process }}"></opening-processes-statistics>
@endsection
