@extends('layouts.app')

@section('content')
    @if (session('status'))
        <p class="message">{{ session('status') }}</p>
    @endif

    <h1>{{ $rencontre->titre }}</h1>

    <p><strong>Date :</strong> {{ $rencontre->date->format('d/m/Y') }}</p>
    <p><strong>Endroit :</strong> {{ $rencontre->lieu }}</p>
    <p><strong>Places :</strong> {{ $rencontre->places }}</p>
    <p><strong>Organisée par :</strong> {{ $rencontre->user->name }}</p>

    @if ($rencontre->description)
        <p>{{ $rencontre->description }}</p>
    @endif

    {{-- L'inscription sera branchée au récit 3 --}}
    <button type="button" class="bouton" disabled>S'inscrire</button>

    <p><a href="{{ route('activites.index') }}">← Retour aux activités</a></p>
@endsection