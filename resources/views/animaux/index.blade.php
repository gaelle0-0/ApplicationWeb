@extends('layouts.app')

@section('title', __('interface.animals'))

@section('content')
    <h1>{{ __('interface.animals') }}</h1>

    @if (session('status')) <p>{{ session('status') }}</p> @endif

    <a class="bouton" href="{{ route('animaux.create') }}">{{ __('interface.add') }}</a>

    <label for="search">{{ __('interface.search') }}</label>
    <input id="search" type="search" autocomplete="off"
           data-search-url="{{ route('recherche.animaux') }}"
           data-searching="{{ __('interface.searching') }}"
           data-empty="{{ __('interface.no_results') }}"
           data-count="{{ __('interface.results') }}"
           data-error="{{ __('interface.search_error') }}">
    <p id="search-status" role="status" aria-live="polite"></p>
    <ul id="search-results"></ul>

    <div class="grille">
        @forelse ($animaux as $animal)
            <article class="carte">
                <h2><a href="{{ route('animaux.show', $animal) }}">{{ $animal->nom }}</a></h2>
                <p>Je suis un {{ $animal->espece }}</p>
                <p>Mon bestie est {{ $animal->user->name }}!!</p>
            </article>
        @empty
            <p>{{ __('interface.no_animals') }}</p>
        @endforelse
    </div>

    {{ $animaux->links() }}
@endsection

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}" defer></script>
@endpush