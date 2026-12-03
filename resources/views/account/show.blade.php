@extends('layouts.app')

@section('title', 'Mon compte')

@section('content')
    <h1>Mon compte : {{ $user->name }}</h1>

    <p><a class="bouton" href="{{ route('animaux.create') }}">{{ __('interface.add') }}</a></p>

    <h2>Mes animaux</h2>
    @forelse ($animaux as $animal)
        <p><a href="{{ route('animaux.show', $animal) }}">{{ $animal->nom }}</a> ({{ $animal->espece }})</p>
    @empty
        <p>Aucun animal.</p>
    @endforelse
    <a href="{{ route('activites.create') }}" class="bouton">Créer une activité</a>
    <h2>Messages</h2>
    @forelse (auth()->user()->notifications->take(5) as $notification)
        <p>{{ $notification->data['message'] }}
        <small>({{ $notification->created_at->format('d/m/Y H:i') }})</small></p>
    @empty
        <p>Aucun message.</p>
    @endforelse
@endsection