<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Grão & Folha — cafés, chás e pequenos rituais.">
    <link rel="icon" type="image/png" href="{{ asset('images/grao-folha/logo.png') }}">
    <title>@yield('title', 'Grão & Folha')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/grao-folha/logo.png') }}" alt=""><span>Grão & Folha<span class="brand-sub"> CAFÉ · CHÁ · RITUAL</span></span></a>
    <button class="menu-button" type="button" aria-label="Abrir navegação"><span></span><span></span><span></span></button>
    <nav class="nav-links">
        <a href="{{ route('produtos.index') }}">Loja</a>
        <a href="{{ route('categorias.index') }}">Coleções</a>
        <a href="{{ route('carrinho.index') }}">Carrinho @if(count(session('carrinho', [])))<b>{{ array_sum(session('carrinho', [])) }}</b>@endif</a>
        <a href="{{ route('contacto') }}">Contacto</a>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.produtos.index') }}">Administração</a>
            @else
                <a href="{{ route('sugestoes.create') }}">Sugerir produto</a>
                <a href="{{ route('pedidos.index') }}">Minhas compras</a>
            @endif
            <span class="nav-user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="button ghost small" type="submit">Sair</button></form>
        @else
            <a href="{{ route('login') }}">Entrar</a>
            <a class="button small" href="{{ route('register') }}">Criar conta</a>
        @endauth
    </nav>
</header>

<main class="container">
    @if($errors->any())
        <div class="alert alert-error"><strong>Corrige os seguintes erros:</strong><ul>@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>
    @endif
    @if(session('status'))<div class="alert">{{ session('status') }}</div>@endif
    @isset($destaque)
        <section class="card destaque"><a href="{{ route('produtos.show', $destaque) }}"><img src="{{ imagem_url($destaque->imagem_url) }}" alt="{{ $destaque->nome }}"></a><div><span class="eyebrow">Da nossa seleção</span><strong>{{ $destaque->nome }}</strong><p>{{ $destaque->marca }} · {{ $destaque->categoria->nome }}</p><a href="{{ route('produtos.show', $destaque) }}">Descobrir produto →</a></div></section>
    @endisset
    @yield('content')
</main>
<footer><div class="footer-brand"><img src="{{ asset('images/grao-folha/logo.png') }}" alt=""><div><strong>Grão & Folha</strong><span>Pequenos rituais, bons ingredientes.</span></div></div><div><strong>Explorar</strong><a href="{{ route('produtos.index') }}">Loja</a> · <a href="{{ route('categorias.index') }}">Coleções</a> · <a href="{{ route('contacto') }}">Contacto</a></div><div><strong>Projeto académico</strong>Aplicações Centradas em Redes · 2026/27</div></footer>
</body>
</html>
