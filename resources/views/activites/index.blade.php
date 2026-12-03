@extends('layouts.app')

@section('content')
    <h1>Activités à venir</h1>

    <a href="{{ route('activites.create') }}" class="bouton">Créer une activité</a>

    @forelse ($rencontres as $rencontre)
        <article class="carte-activite">
            <h2>
                <a href="{{ route('activites.show', $rencontre) }}">{{ $rencontre->titre }}</a>
            </h2>
            <p>{{ $rencontre->date->format('d/m/Y') }} · {{ $rencontre->lieu }}</p>
            <p>{{ $rencontre->places }} places</p>
        </article>
    @empty
        <p>Aucune activité à venir pour le moment.</p>
    @endforelse

    {{ $rencontres->links() }}
@endsection