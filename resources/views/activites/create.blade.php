@extends('layouts.app') 

@section('content')
    <h1>Créer une activité</h1>

    <form method="POST" action="{{ route('activites.store') }}">
        @csrf

        <label for="titre">Titre</label>
        <input id="titre" name="titre" type="text" value="{{ old('titre') }}">
        @error('titre') <p class="erreur">{{ $message }}</p> @enderror

        <label for="date">Date</label>
        <input id="date" name="date" type="date" value="{{ old('date') }}">
        @error('date') <p class="erreur">{{ $message }}</p> @enderror

        <label for="lieu">Endroit</label>
        <input id="lieu" name="lieu" type="text" value="{{ old('lieu') }}">
        @error('lieu') <p class="erreur">{{ $message }}</p> @enderror

        <label for="places">Nombre de places</label>
        <input id="places" name="places" type="number" min="1" value="{{ old('places') }}">
        @error('places') <p class="erreur">{{ $message }}</p> @enderror

        <label for="description">Description (facultatif)</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        @error('description') <p class="erreur">{{ $message }}</p> @enderror

        <button type="submit">Créer l'activité</button>
    </form>
@endsection