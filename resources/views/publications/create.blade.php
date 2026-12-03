@extends('layouts.app')

@section('content')
    <h1>Publier une photo</h1>

    @if ($mesAnimaux->isEmpty())
        <p>Vous devez d'abord créer le profil d'un animal.</p>
    @else
        <form method="POST" action="{{ route('publications.store') }}" enctype="multipart/form-data">
            @csrf

            <label for="animal_id">Profil de l'animal</label>
            <select id="animal_id" name="animal_id">
                <option value="">-- Choisir un animal --</option>
                @foreach ($mesAnimaux as $animal)
                    <option value="{{ $animal->id }}"
                        @selected(old('animal_id', $animalChoisi) == $animal->id)>
                        {{ $animal->nom }}
                    </option>
                @endforeach
            </select>
            @error('animal_id') <p class="erreur">{{ $message }}</p> @enderror

            <label for="image">Photo</label>
            <input id="image" name="image" type="file" accept="image/*">
            @error('image') <p class="erreur">{{ $message }}</p> @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="2200">{{ old('description') }}</textarea>
            @error('description') <p class="erreur">{{ $message }}</p> @enderror

            <button type="submit">Publier</button>
        </form>
    @endif
@endsection