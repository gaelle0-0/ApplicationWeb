@extends('layouts.app')

@section('title', $animal->nom)

@section('content')
<div class="page-profil">

    @if (session('status'))
        <p class="message">{{ session('status') }}</p>
    @endif

    {{-- ===== En-tête du profil ===== --}}
    <section class="profil">
        <div class="profil-photo">
            @if ($animal->image_path)
                <img src="{{ Storage::disk('public')->url($animal->image_path) }}"
                     alt="{{ $animal->nom }}">
            @else
                <span class="profil-initiale">{{ mb_substr($animal->nom, 0, 1) }}</span>
            @endif
        </div>

        <div class="profil-infos">
            <div class="profil-entete">
                <h1>{{ $animal->nom }}</h1>

                <div class="profil-actions">
                    @can('update', $animal)
                        <a class="bouton" href="{{ route('animaux.edit', $animal) }}">{{ __('interface.edit') }}</a>
                    @endcan

                    @can('delete', $animal)
                        <form method="POST" action="{{ route('animaux.destroy', $animal) }}"
                              onsubmit="return confirm('Supprimer ce profil?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bouton-danger">{{ __('interface.delete') }}</button>
                        </form>
                    @endcan
                </div>
            </div>

            <p class="profil-stats">
                <strong>{{ $animal->publications->count() }}</strong>
                {{ $animal->publications->count() > 1 ? 'publications' : 'publication' }}
            </p>

            <p>{{ $animal->espece }} · par <strong>{{ $animal->user->name }}</strong></p>

            @if ($animal->groupe)
                <p><span class="badge-groupe">{{ $animal->groupe->nom }}</span></p>
            @endif

            {{-- Choix du groupe, seulement pour le propriétaire --}}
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
        </div>
    </section>

    {{-- ===== Publications ===== --}}
    <div class="onglet-publications">
        <h2>Publications</h2>

        @can('update', $animal)
            <a href="{{ route('publications.create', ['animal' => $animal->id]) }}" class="bouton">
                Publier une photo
            </a>
        @endcan
    </div>

    <div class="grille-profil">
        @forelse ($animal->publications as $publication)
            <a href="{{ route('publications.show', $publication) }}">
                <img src="{{ $publication->imageUrl() }}" alt="Publication de {{ $animal->nom }}">
            </a>
        @empty
            <p class="vide">Aucune publication pour le moment.</p>
        @endforelse
    </div>

    {{-- ===== Commentaires ===== --}}
    <section class="commentaires-animal">
        <h2>Commentaires</h2>
        @forelse ($animal->comments as $comment)
            <article>
                <p>{{ $comment->commentaire }}</p>
            </article>
        @empty
            <p class="vide">Aucun commentaire.</p>
        @endforelse
    </section>

    <p><a href="{{ route('animaux.index') }}">← {{ __('interface.back') }}</a></p>
</div>
@endsection