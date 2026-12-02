@extends('layouts.app')
@section('title', 'Novo produto — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Administração</span><h2>Adicionar produto</h2></div></div>
<form class="card form-card" method="POST" action="{{ route('admin.produtos.store') }}" enctype="multipart/form-data">@csrf
<label for="categoria_id">Coleção</label><select id="categoria_id" name="categoria_id" required><option value="">Seleciona uma coleção</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>@endforeach</select>
<label for="nome">Nome do produto</label><input id="nome" name="nome" required value="{{ old('nome') }}">
<label for="marca">Marca / produtor</label><input id="marca" name="marca" required value="{{ old('marca') }}">
<div class="form-pair"><div><label for="preco">Preço (€)</label><input id="preco" name="preco" type="number" step="0.01" min="0.01" required value="{{ old('preco') }}"></div><div><label for="stock">Stock</label><input id="stock" name="stock" type="number" min="0" required value="{{ old('stock',1) }}"></div></div>
<label for="descricao">Descrição</label><textarea id="descricao" name="descricao" required>{{ old('descricao') }}</textarea>
<label for="imagem">Imagem do produto</label><input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp" required>
<label class="checkbox-label"><input type="checkbox" name="aprovado" value="1" checked> Publicar na loja</label>
<div class="form-actions"><button type="submit">Guardar produto</button><a class="button ghost" href="{{ route('admin.produtos.index') }}">Cancelar</a></div>
</form>
@endsection
