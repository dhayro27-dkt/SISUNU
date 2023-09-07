@extends('layouts.admin')

@section('content')
    <evaluation-modalities-manage :convocatory_modality="{{ $convocatory_modality }}"></evaluation-modalities-manage>
@endsection
