@extends('layouts.admin')

@section('content')
    <registers-competences :competence_model="{{ $competenceModel }}"></registers-competences>
@endsection
