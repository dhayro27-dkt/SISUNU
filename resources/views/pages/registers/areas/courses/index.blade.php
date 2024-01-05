@extends('layouts.admin')

@section('content')
    <registers-areas-courses :area="{{ $area }}"></registers-areas-courses>
@endsection
