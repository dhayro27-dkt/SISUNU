@extends('layouts.admin')

@section('content')
    <settings-profile :user_id="{{ auth()->id() }}"></settings-profile>
@endsection
