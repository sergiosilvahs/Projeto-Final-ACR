@extends('layouts.app')
@section('title', 'Grão & Folha — Café, chá e ritual')
@section('content')
<section class="hero">
    <div><span class="eyebrow">Pequenos rituais, grandes sabores</span><h1>Faz uma pausa.<br><span>Saboreia o momento.</span></h1><p>Cafés de origem, chás especiais e acessórios escolhidos com cuidado. Encontra o teu próximo ritual favorito.</p><div class="hero-actions"><a class="button" href="{{ route('produtos.index') }}">Explorar a loja →</a><a class="button ghost" href="{{ route('categorias.index') }}">Ver coleções</a></div><div class="stats"><div class="stat"><strong>{{ $totalProdutos }}</strong><span>produtos selecionados</span></div><div class="stat"><strong>{{ $categorias->count() }}</strong><span>coleções</span></div><div class="stat"><strong>100%</strong><span>feito para saborear</span></div></div></div>
    <div class="hero-visual"><img src="{{ asset('images/grao-folha/cafe-etiopia.jpg') }}" alt="Café de origem preparado para saborear"><span>☕</span><div class="floating-book">origem · aroma · pausa</div></div>
</section>
<div class="section-head"><div><span class="eyebrow">Explora as coleções</span><h2>Um sabor para cada momento</h2><p>Descobre cafés, chás e acessórios para preparar em casa.</p></div><a href="{{ route('categorias.index') }}">Ver coleções →</a></div>
<div class="grid">@foreach($categorias as $categoria)<article class="card category-card"><a class="category-image" href="{{ route('categorias.show',$categoria) }}"><img src="{{ imagem_url($categoria->imagem_url) }}" alt="{{ $categoria->nome }}" loading="lazy"></a><div class="category-body"><div class="category-icon">✦</div><h3><a href="{{ route('categorias.show',$categoria) }}">{{ $categoria->nome }}</a></h3><p>{{ $categoria->descricao }}</p><small>{{ $categoria->produtos_count }} produto(s) →</small></div></article>@endforeach</div>
<div class="section-head"><div><span class="eyebrow">Grão & Folha</span><h2>Um bom dia começa devagar</h2></div><a href="{{ route('produtos.index') }}">Descobrir a loja →</a></div>
@endsection
