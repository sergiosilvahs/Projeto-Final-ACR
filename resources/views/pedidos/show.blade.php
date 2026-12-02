@extends('layouts.app')
@section('title', 'Pedido — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Pedido registado</span><h2>{{ $pedido->referencia }}</h2><p>{{ $pedido->created_at->format('d/m/Y H:i') }} · Compra de demonstração, sem pagamento.</p></div><a class="button ghost" href="{{ route('pedidos.index') }}">Minhas compras</a></div>
<section class="card checkout-summary">
    @foreach($pedido->itens as $item)
        <div class="spec-row"><span>{{ $item->nome_produto }} — {{ $item->marca }} × {{ $item->quantidade }}</span><strong>{{ number_format((float)$item->preco_unitario * $item->quantidade,2,',',' ') }} €</strong></div>
    @endforeach
    <div class="cart-total"><span>Total do pedido</span><strong>{{ number_format((float)$pedido->total,2,',',' ') }} €</strong></div>
    <p class="fine-print">Este pedido não corresponde a uma transação real.</p>
</section>
@endsection
