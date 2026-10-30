@extends('layouts.app')

@section('title', 'Modifier ' . $animal->nom)

@section('content')
    @if (session('status')) <p>{{ session('status') }}</p> @endif
    <h1>Modifier un animal</h1>
    <form method="post" action="{{ route('animaux.update', $animal) }}" enctype="multipart/form-data">
        @method('PATCH')
        @include('animaux._form')
    </form>
    @if ($animal->image_path)
        <form id="supprimer-photo" method="post" action="{{ route('animaux.image.destroy', $animal) }}">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection