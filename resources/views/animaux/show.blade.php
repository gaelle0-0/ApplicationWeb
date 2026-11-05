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

    @can('delete', $animal)
        <form method="post" action="{{ route('animaux.destroy', $animal) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="bouton danger">{{ __('interface.delete') }}</button>
        </form>
    @endcan
@endsection