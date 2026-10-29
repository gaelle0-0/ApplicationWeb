<h1>Animaux publiés</h1>

@forelse ($animaux as $animal)
    <article>
        <h2><a href="{{ route('animaux.show', $animal) }}">{{ $animal->nom }}</a></h2>
        <p>Par {{ $animal->user->name }}</p>
    </article>
@empty
    <p>Aucun animal publié.</p>
@endforelse

{{ $animaux->links() }}
