<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/boutons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cartes.css') }}">
    @vite(['resources/js/spa.js'])
</head>
<body>
    <div id="app"></div>
</body>
</html>
