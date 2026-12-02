@extends('layouts.app')
@section('title', 'Minhas compras — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">A tua conta</span><h2>Minhas compras</h2><p>Histórico dos teus pedidos.</p></div></div>
@forelse($pedidos as $pedido)
    <article class="card order-card"><div><span class="eyebrow">Pedido</span><strong>{{ $pedido->referencia }}</strong><p class="meta">{{ $pedido->created_at->format('d/m/Y H:i') }} · {{ $pedido->itens_count }} artigo(s)</p></div><strong class="price">{{ number_format((float)$pedido->total,2,',',' ') }} €</strong><a class="button ghost small" href="{{ route('pedidos.show',$pedido) }}">Ver pedido</a></article>
@empty
    <div class="card empty"><h3>Ainda não tens compras</h3><p>Os pedidos que registares aparecerão aqui.</p><a class="button" href="{{ route('produtos.index') }}">Explorar a loja</a></div>
@endforelse
<div class="pagination-wrap">{{ $pedidos->links() }}</div>
@endsection
