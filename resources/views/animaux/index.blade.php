<h1>Animaux publiés</h1>

@forelse ($animaux as $animal)
    <article>
        <h2><a href="{{ route('animaux.show', $animal) }}">{{ $animal->nom }}</a></h2>
        <p>Je suis un  {{ $animal->espece }}</p>
        <p>Mon bestie est  {{ $animal->user->name }}!!</p>

    </article>
@empty
    <p>Aucun animal publié.</p>
@endforelse
<p><a href="{{ route('animaux.create') }}">Ajouter un animal</a></p>
{{ $animaux->links() }}
