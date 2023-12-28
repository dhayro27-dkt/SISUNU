@extends('layouts.admin')

@section('content')
    <settings-users-statistics :user_id="{{ auth()->id() }}" :year="{{ now()->year }}"></settings-users-statistics>
@endsection
