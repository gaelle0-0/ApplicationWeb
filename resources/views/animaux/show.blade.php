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

<p><a href="{{ route('animaux.edit', $animal) }}">Modifier</a></p>
<form method="post" action="{{ route('animaux.destroy', $animal) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
<p><a href="{{ route('animaux.index', $animal) }}">Retour</a></p>
