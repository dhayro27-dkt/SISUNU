@extends('layouts.admin')

@section('content')
    <registers-alternatives :question="{{$question}}"></registers-alternatives>
@endsection
