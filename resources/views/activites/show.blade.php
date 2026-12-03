@extends('layouts.app')

@section('content')
    @if (session('status'))
        <p class="message">{{ session('status') }}</p>
    @endif

    <h1>{{ $rencontre->titre }}</h1>
    @php $complet = $rencontre->animaux_count >= $rencontre->places; @endphp

    <p><strong>Date :</strong> {{ $rencontre->date->format('d/m/Y') }}</p>
    <p><strong>Endroit :</strong> {{ $rencontre->lieu }}</p>
    <p><strong>Places :</strong>
        {{ $rencontre->animaux_count }} / {{ $rencontre->places }}
        @if ($complet) — <strong>Complet</strong> @endif
    </p>
    <p><strong>Organisée par :</strong> {{ $rencontre->user->name }}</p>

    @if ($rencontre->description)
        <p>{{ $rencontre->description }}</p>
    @endif

    {{-- Inscription --}}
    @if ($complet)
        <p>Cette activité est pleine.</p>
    @elseif ($mesAnimaux->isEmpty())
        <p>Aucun de vos animaux ne peut être inscrit (déjà inscrits ou aucun animal).</p>
    @else
        <form method="POST" action="{{ route('activites.inscriptions.store', $rencontre) }}">
            @csrf
            <label for="animal_id">Animal à inscrire</label>
            <select id="animal_id" name="animal_id">
                <option value="">-- Choisir un animal --</option>
                @foreach ($mesAnimaux as $animal)
                    <option value="{{ $animal->id }}" @selected(old('animal_id') == $animal->id)>
                        {{ $animal->nom }}
                    </option>
                @endforeach
            </select>
            @error('animal_id') <p class="erreur">{{ $message }}</p> @enderror

            <button type="submit" class="bouton">S'inscrire</button>
        </form>
    @endif

    {{-- Participants --}}
    @if ($rencontre->animaux->isNotEmpty())
        <h2>Participants</h2>
        <ul>
            @foreach ($rencontre->animaux as $participant)
                <li>{{ $participant->nom }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Suppression, seulement pour l'organisateur --}}
    @can('delete', $rencontre)
        <form method="POST" action="{{ route('activites.destroy', $rencontre) }}"
            onsubmit="return confirm('Supprimer cette activité?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bouton-danger">Supprimer l'activité</button>
        </form>
    @endcan
    <p><a href="{{ route('activites.index') }}">← Retour aux activités</a></p>
@endsection