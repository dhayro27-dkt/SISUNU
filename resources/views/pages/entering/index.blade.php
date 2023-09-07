@extends('layouts.admin')

@section('content')
    <incoming-students :process="{{ $process }}"></incoming-students>
@endsection
