@extends('layouts.app')

@section('title', $animal->nom)

@section('content')
    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <article>
        <h1>{{ $animal->nom }}</h1>
        <p>{{ $animal->espece }} — par {{ $animal->user->name }}</p>
        @if ($animal->image_path)
            <img src="{{ Storage::disk('public')->url($animal->image_path) }}"
                 alt="{{ $animal->nom }}">
        @endif
    </article>

    <h2>Commentaires</h2>
    @forelse ($animal->comments as $comment)
        <article>
            <p>{{ $comment->commentaire }}</p>
        </article>
    @empty
        <p>Aucun commentaire.</p>
    @endforelse

    <p class="actions">
        @can('update', $animal)
            <a class="bouton" href="{{ route('animaux.edit', $animal) }}">{{ __('interface.edit') }}</a>
        @endcan
        <a class="bouton" href="{{ route('animaux.index') }}">{{ __('interface.back') }}</a>
    </p>

    @if ($animal->groupe)
        <p>Groupe : <strong>{{ $animal->groupe->nom }}</strong></p>
    @endif

    {{-- Bouton + liste, seulement pour le propriétaire --}}
    @can('update', $animal)
        <details class="choix-groupe" @if ($errors->has('groupe_id')) open @endif>
            <summary class="bouton">
                {{ $animal->groupe ? 'Changer de groupe' : 'Ajouter à un groupe' }}
            </summary>

            <form method="POST" action="{{ route('animaux.groupe.update', $animal) }}">
                @csrf
                @method('PUT')

                <label for="groupe_id">Groupe</label>
                <select id="groupe_id" name="groupe_id">
                    <option value="">-- Choisir un groupe --</option>
                    @foreach ($groupes as $groupe)
                        <option value="{{ $groupe->id }}"
                            @selected(old('groupe_id', $animal->groupe_id) == $groupe->id)>
                            {{ $groupe->nom }}
                        </option>
                    @endforeach
                </select>

                @error('groupe_id')
                    <p class="erreur">{{ $message }}</p>
                @enderror

                <button type="submit">Confirmer</button>
            </form>
        </details>
    @endcan
    
    <h2>Publications</h2>

    @can('update', $animal)
        <a href="{{ route('publications.create', ['animal' => $animal->id]) }}" class="bouton">
            Publier une photo
        </a>
    @endcan

    <div class="grille-profil">
        @forelse ($animal->publications as $publication)
            <a href="{{ route('publications.show', $publication) }}">
                <img src="{{ $publication->imageUrl() }}" alt="Publication de {{ $animal->nom }}">
            </a>
        @empty
            <p>Aucune publication.</p>
        @endforelse
    </div>
    @can('delete', $animal)
        <form method="post" action="{{ route('animaux.destroy', $animal) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bouton danger">{{ __('interface.delete') }}</button>
        </form>
    @endcan
@endsection