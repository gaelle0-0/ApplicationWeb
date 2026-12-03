@extends('layouts.app')

@section('title', 'Mon compte')

@section('content')
@php $messages = auth()->user()->notifications->take(5); @endphp

<div class="page-profil">

    @if (session('status'))
        <p class="message">{{ session('status') }}</p>
    @endif

    {{-- ===== En-tête du compte ===== --}}
    <section class="profil">
        <div class="profil-photo">
            <span class="profil-initiale">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        </div>

        <div class="profil-infos">
            <div class="profil-entete">
                <h1>{{ $user->name }}</h1>
            </div>

            <p class="profil-stats">
                <strong>{{ $animaux->count() }}</strong> {{ $animaux->count() > 1 ? 'animaux' : 'animal' }}
                &nbsp;·&nbsp;
                <strong>{{ $messages->count() }}</strong> {{ $messages->count() > 1 ? 'messages' : 'message' }}
            </p>

            <div class="profil-actions compte-actions">
                <a class="bouton" href="{{ route('animaux.create') }}">{{ __('interface.add') }}</a>
                <a class="bouton" href="{{ route('publications.create') }}">Publier une photo</a>
                <a class="bouton" href="{{ route('activites.create') }}">Créer une activité</a>
            </div>
        </div>
    </section>

    {{-- ===== Mes animaux ===== --}}
    <div class="onglet-publications">
        <h2>Mes animaux</h2>
    </div>

    <div class="grille-animaux">
        @forelse ($animaux as $animal)
            <a class="animal-rond" href="{{ route('animaux.show', $animal) }}">
                <span class="animal-rond-photo">
                    @if ($animal->image_path)
                        <img src="{{ Storage::disk('public')->url($animal->image_path) }}" alt="{{ $animal->nom }}">
                    @else
                        <span class="profil-initiale">{{ mb_substr($animal->nom, 0, 1) }}</span>
                    @endif
                </span>
                <span class="animal-rond-nom">{{ $animal->nom }}</span>
                <span class="animal-rond-espece">{{ $animal->espece }}</span>
            </a>
        @empty
            <p class="vide">Aucun animal. Ajoutez votre premier compagnon!</p>
        @endforelse
    </div>

    {{-- ===== Messages ===== --}}
    <div class="onglet-publications">
        <h2>Messages</h2>
    </div>

    <ul class="liste-messages">
        @forelse ($messages as $notification)
            <li class="{{ $notification->read_at ? '' : 'non-lu' }}">
                <span>{{ $notification->data['message'] }}</span>
                <small>{{ $notification->created_at->format('d/m/Y H:i') }}</small>
            </li>
        @empty
            <li class="vide">Aucun message.</li>
        @endforelse
    </ul>
</div>
@endsection