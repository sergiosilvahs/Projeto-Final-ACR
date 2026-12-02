@extends('layouts.app')
@section('title', 'Coleções — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Descobre novos sabores</span><h2>As nossas coleções</h2><p>{{ $categorias->count() }} coleções para explorar.</p></div></div>
<div class="grid">@foreach($categorias as $categoria)<article class="card category-card"><a class="category-image" href="{{ route('categorias.show',$categoria) }}"><img src="{{ imagem_url($categoria->imagem_url) }}" alt="{{ $categoria->nome }}" loading="lazy"></a><div class="category-body"><div class="category-icon">✦</div><h3><a href="{{ route('categorias.show',$categoria) }}">{{ $categoria->nome }}</a></h3><p>{{ $categoria->descricao }}</p><small>{{ $categoria->produtos_count }} produto(s) →</small></div></article>@endforeach</div>
@endsection
