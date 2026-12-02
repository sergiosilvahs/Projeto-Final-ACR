@extends('layouts.app')
@section('title', 'Loja — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Da origem à tua chávena</span><h2>Descobre a loja</h2><p>{{ $produtos->total() }} produto(s) disponíveis</p></div>@auth @if(auth()->user()->is_admin)<a class="button small" href="{{ route('admin.produtos.create') }}">+ Adicionar produto</a>@endif @endauth</div>
<form class="filtros" method="GET" action="{{ route('produtos.index') }}">
<div><label for="categoria">Coleção</label><select id="categoria" name="categoria"><option value="">Todas as coleções</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(request('categoria')==$categoria->id)>{{ $categoria->nome }}</option>@endforeach</select></div>
<div><label for="q">Pesquisar</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Produto ou marca"></div>
<div><label for="sort">Ordenar</label><select id="sort" name="sort"><option value="nome" @selected($sort==='nome')>Nome</option><option value="preco" @selected($sort==='preco')>Preço</option><option value="created_at" @selected($sort==='created_at')>Novidades</option></select></div>
<input type="hidden" name="dir" value="{{ $dir }}">
<div><button type="submit">Filtrar produtos</button></div>
</form>
<form class="sort-direction" method="GET" action="{{ route('produtos.index') }}">
<input type="hidden" name="categoria" value="{{ request('categoria') }}">
<input type="hidden" name="q" value="{{ request('q') }}">
<input type="hidden" name="sort" value="{{ $sort }}">
<span class="meta">Ordenação:</span>
<button class="button small ghost {{ $dir==='asc'?'active':'' }}" type="submit" name="dir" value="asc" aria-pressed="{{ $dir==='asc'?'true':'false' }}">Ascendente ↑</button>
<button class="button small ghost {{ $dir==='desc'?'active':'' }}" type="submit" name="dir" value="desc" aria-pressed="{{ $dir==='desc'?'true':'false' }}">Descendente ↓</button>
</form>
<div class="grid">@forelse($produtos as $produto)<article class="card product-card"><a class="product-image" href="{{ route('produtos.show',$produto) }}"><img src="{{ imagem_url($produto->imagem_url) }}" alt="{{ $produto->nome }}" loading="lazy"></a><div class="product-body"><span class="product-category">{{ $produto->categoria->nome }}</span><h3><a href="{{ route('produtos.show',$produto) }}">{{ $produto->nome }}</a></h3><span class="meta">{{ $produto->marca }}</span><span class="price">{{ number_format((float)$produto->preco,2,',',' ') }} €</span><form method="POST" action="{{ route('carrinho.adicionar',$produto) }}">@csrf<button class="ghost small" type="submit">＋ Adicionar ao carrinho</button></form></div></article>@empty<div class="card empty">Não encontramos produtos com estes filtros. Experimenta outra pesquisa.</div>@endforelse</div>
<div class="pagination-wrap">{{ $produtos->links() }}</div>
@endsection
