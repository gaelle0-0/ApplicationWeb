@extends('layouts.app')

@section('title', 'Modifier ' . $animal->nom)

@section('content')
    <h1>Modifier un animal</h1>
    <form method="post" action="{{ route('animaux.update', $animal) }}" enctype="multipart/form-data">
        @method('PATCH')
        @include('animaux._form')
    </form>
@endsection