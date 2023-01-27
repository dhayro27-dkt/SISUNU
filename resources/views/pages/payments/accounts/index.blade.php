@extends('layouts.admin')

@section('content')
    <payments-accounts :entity="{{ $paymentEntity }}"></payments-accounts>
@endsection
