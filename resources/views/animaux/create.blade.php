@extends('layouts.app')

@section('title', 'Ajouter un animal')

@section('content')
    <h1>Ajouter un animal</h1>
    <form method="post" action="{{ route('animaux.store') }}" enctype="multipart/form-data">
        @include('animaux._form', ['animal' => null])
    </form>
@endsection