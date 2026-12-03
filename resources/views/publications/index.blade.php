@extends('layouts.app')

@section('content')
    <h1>Publications</h1>

    <form method="GET" action="{{ route('publications.index') }}" class="recherche">
        <label for="q">Rechercher</label>
        <input id="q" name="q" type="search" value="{{ $recherche }}"
               placeholder="Nom, espèce ou description">
        <button type="submit">Rechercher</button>
    </form>

    @auth
        <a href="{{ route('publications.create') }}" class="bouton">Publier une photo</a>
    @endauth

    <div class="grille-publications">
        @forelse ($publications as $publication)
            <article class="carte-publication">
                <a href="{{ route('publications.show', $publication) }}">
                    <img src="{{ $publication->imageUrl() }}"
                         alt="Photo de {{ $publication->animal->nom }}">
                </a>
                <p>
                    <a href="{{ route('animaux.show', $publication->animal) }}">
                        <strong>{{ $publication->animal->nom }}</strong>
                    </a>
                    · ♥ {{ $publication->likeurs_count }}
                    · 💬 {{ $publication->commentaires_count }}
                </p>
                @if ($publication->description)
                    <p>{{ \Illuminate\Support\Str::limit($publication->description, 100) }}</p>
                @endif
            </article>
        @empty
            <p>
                @if ($recherche !== '')
                    Aucune publication ne correspond à « {{ $recherche }} ».
                @else
                    Aucune publication pour le moment.
                @endif
            </p>
        @endforelse
    </div>

    {{ $publications->links() }}
@endsection