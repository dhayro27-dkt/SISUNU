@extends('layouts.admin')

@section('content')
    <registers-modality-payment-types :modality="{{ $modality }}"></registers-modality-payment-types>
@endsection
