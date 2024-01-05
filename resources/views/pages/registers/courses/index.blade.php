@extends('layouts.admin')

@section('content')
    <registers-courses :curricular_area="{{ $curricularArea }}"></registers-courses>
@endsection
