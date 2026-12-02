@extends('layouts.app')
@section('title', 'Confirmar pedido — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Último passo</span><h2>Confirmar pedido</h2><p>O pedido ficará associado à tua conta.</p></div></div>
<section class="card checkout-summary">
    @foreach($produtos as $produto)
        <div class="spec-row"><span>{{ $produto->nome }} × {{ $carrinho[$produto->id] }}</span><strong>{{ number_format((float)$produto->preco * (int)$carrinho[$produto->id],2,',',' ') }} €</strong></div>
    @endforeach
    <div class="cart-total"><span>Total</span><strong>{{ number_format((float)$total,2,',',' ') }} €</strong></div>
    <p class="fine-print">Pedido de demonstração académica. Não recolhemos dados bancários nem processamos pagamentos.</p>
    <form method="POST" action="{{ route('carrinho.finalizar') }}">@csrf<button type="submit">Registar pedido →</button><a class="button ghost" href="{{ route('carrinho.index') }}">Voltar ao carrinho</a></form>
</section>
@endsection
