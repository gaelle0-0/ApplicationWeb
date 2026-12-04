@extends('layouts.app')

@section('content')
    <article class="publication">
        <p>
            <a href="{{ route('animaux.show', $publication->animal) }}">
                <strong>{{ $publication->animal->nom }}</strong>
            </a>
            · publié par {{ $publication->user->name }}
            · {{ $publication->created_at->format('d/m/Y') }}
        </p>

        <img src="{{ $publication->imageUrl() }}" alt="Photo de {{ $publication->animal->nom }}">

        @if ($publication->description)
            <p>{{ $publication->description }}</p>
        @endif

        {{-- Like --}}
        @auth
            <form method="POST" action="{{ route('publications.aimer', $publication) }}">
                @csrf
                <button type="submit" class="bouton-like">
                    {{ $dejaAime ? '♥ Je n\'aime plus' : '♡ J\'aime' }}
                </button>
            </form>
        @endauth
        <p>{{ $publication->likeurs_count }} j'aime</p>

        {{-- Commentaires --}}
        <h2>Commentaires</h2>
        @forelse ($publication->commentaires as $commentaire)
            <p><strong>{{ $commentaire->user->name }}</strong> {{ $commentaire->contenu }}</p>
        @empty
            <p>Aucun commentaire.</p>
        @endforelse

        @auth
            <form method="POST" action="{{ route('publications.commentaires.store', $publication) }}">
                @csrf
                <label for="contenu">Ajouter un commentaire</label>
                <textarea id="contenu" name="contenu" maxlength="500">{{ old('contenu') }}</textarea>
                @error('contenu') <p class="erreur">{{ $message }}</p> @enderror
                <button type="submit">Commenter</button>
            </form>
        @else
            <p><a href="{{ route('login') }}">Connectez-vous</a> pour aimer ou commenter.</p>
        @endauth
        @can('delete', $publication)
            <form method="POST" action="{{ route('publications.destroy', $publication) }}"
                onsubmit="return confirm('Supprimer cette publication?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bouton-danger">Supprimer la publication</button>
            </form>
        @endcan
    </article>
@endsection