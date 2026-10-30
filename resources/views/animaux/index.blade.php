<h1>Animaux publiés</h1>

<p><a href="{{ route('animaux.create') }}">Ajouter un animal</a></p>

<label for="search">Rechercher un animal</label>
<input id="search" type="search" autocomplete="off"
       data-search-url="{{ route('recherche.animaux') }}"
       data-searching="Recherche en cours..."
       data-empty="Aucun résultat."
       data-count=":count résultat(s)."
       data-error="Recherche temporairement indisponible.">
<p id="search-status" role="status" aria-live="polite"></p>
<ul id="search-results"></ul>

@forelse ($animaux as $animal)
    <article>
        <h2><a href="{{ route('animaux.show', $animal) }}">{{ $animal->nom }}</a></h2>
        <p>Je suis un {{ $animal->espece }}</p>
        <p>Mon bestie est {{ $animal->user->name }}!!</p>
    </article>
@empty
    <p>Aucun animal publié.</p>
@endforelse

{{ $animaux->links() }}

<script src="{{ asset('js/recherche.js') }}" defer></script>