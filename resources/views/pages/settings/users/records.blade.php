@extends('layouts.admin')

@section('content')
    <settings-users-records :user_id="{{ auth()->id() }}" :year="{{ now()->year }}"></settings-users-records>
@endsection
