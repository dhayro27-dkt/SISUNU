@extends('layouts.admin')

@section('content')
    <registers-alternatives :question="{{ $question }}" mode="{{ $mode }}"></registers-alternatives>
@endsection
