<article>
    <h1>{{ $animal->nom }}</h1>
    <p>{{ $animal->espece }} — par {{ $animal->user->name }}</p>
</article>

<h2>Commentaires</h2>
@forelse ($animal->comments as $comment)
    <article>
        <p>{{ $comment->commentaire }}</p>
    </article>
@empty
    <p>Aucun commentaire.</p>
@endforelse