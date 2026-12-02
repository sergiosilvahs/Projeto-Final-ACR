@extends('layouts.app')
@section('title', 'Nova categoria')
@section('content')
<div class="section-head"><div><span class="eyebrow">Área administrativa</span><h2>Nova categoria</h2></div></div>
<form class="card form-card" method="POST" action="{{ route('admin.categorias.store') }}" enctype="multipart/form-data">@csrf
<label for="nome">Nome</label><input id="nome" name="nome" value="{{ old('nome') }}" required>
<label for="descricao">Descrição</label><textarea id="descricao" name="descricao">{{ old('descricao') }}</textarea>
<label for="imagem">Imagem</label><input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp">
<div class="form-actions"><button type="submit">Criar categoria</button><a class="button ghost" href="{{ route('admin.categorias.index') }}">Cancelar</a></div>
</form>
@endsection
