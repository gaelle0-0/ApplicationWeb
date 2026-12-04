<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Réseau d\'animaux')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/boutons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/formulaires.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cartes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/publications.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
    <link rel="stylesheet" href="{{ asset('css/compte.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    @stack('scripts')
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('publications.index') }}">Publications</a>
        <a href="{{ route('spa') }}">App Vue</a>
        @auth
            <a href="{{ route('activites.index') }}">Activités</a>            <a href="{{ route('account.show') }}">Mon compte</a>
            @if (auth()->user()->role === \App\Models\User::ROLE_MANAGER)
                <a href="{{ route('admin.index') }}">Administration</a>
            @endif

            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        @else
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>
    <main>
        @yield('content')
    </main>
    <form method="post" action="{{ route('locale.update') }}" class="langue">
        @csrf
        <label for="locale">{{ __('interface.language') }}</label>
        <select id="locale" name="locale">
            <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
            <option value="en" @selected(app()->getLocale() === 'en')>English</option>
        </select>
        <button type="submit">{{ __('interface.apply') }}</button>
    </form>
    
</body>
</html>