<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/grao-folha/logo.png') }}">
    <title>{{ config('app.name', 'Grão & Folha') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
<main class="auth-shell">
    <a class="brand auth-brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/grao-folha/logo.png') }}" alt=""><span>Grão & Folha<span class="brand-sub"> CAFÉ · CHÁ · RITUAL</span></span></a>
    <section class="card auth-card">{{ $slot }}</section>
    <a class="auth-back" href="{{ route('home') }}">← Voltar à loja</a>
</main>
</body>
</html>
