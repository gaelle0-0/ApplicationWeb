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
            @if ($rencontre->animaux_count >= $rencontre->places)
                <p><strong>Complet</strong></p>
            @else
                <p>{{ $rencontre->places - $rencontre->animaux_count }} places restantes sur {{ $rencontre->places }}</p>
            @endif
        </article>
    @empty
        <p>Aucune activité à venir pour le moment.</p>
    @endforelse

    {{ $rencontres->links() }}
@endsection