@extends('layouts.app')
@section('title', 'Editar categoria')
@section('content')
<div class="section-head"><div><span class="eyebrow">Área administrativa</span><h2>Editar categoria</h2></div></div>
<form class="card form-card" method="POST" action="{{ route('admin.categorias.update',$categoria) }}" enctype="multipart/form-data">@csrf @method('PUT')
<label for="nome">Nome</label><input id="nome" name="nome" value="{{ old('nome',$categoria->nome) }}" required>
<label for="descricao">Descrição</label><textarea id="descricao" name="descricao">{{ old('descricao',$categoria->descricao) }}</textarea>
<label for="imagem">Nova imagem</label><input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp">
<div class="form-actions"><button type="submit">Guardar</button><a class="button ghost" href="{{ route('admin.categorias.index') }}">Cancelar</a></div>
</form>
@endsection
