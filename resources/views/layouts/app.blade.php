<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Réseau d\'animaux')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('scripts')
</head>
<body>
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