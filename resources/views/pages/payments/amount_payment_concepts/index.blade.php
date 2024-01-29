@extends('layouts.admin')

@section('content')
    <payments-amount-payment-concepts :pconcept="{{ $paymentConcept }}"></payments-amount-payment-concepts>
@endsection
