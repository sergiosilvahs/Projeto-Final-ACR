@extends('layouts.app')
@section('title', 'Sugerir produto — Grão & Folha')
@section('content')
<div class="section-head"><div><span class="eyebrow">Comunidade Grão & Folha</span><h2>Sugerir um produto</h2><p>A nossa equipa irá rever a sugestão antes de a publicar.</p></div></div>
<form class="card form-card" method="POST" action="{{ route('sugestoes.store') }}" enctype="multipart/form-data">@csrf
<label for="categoria_id">Coleção</label><select id="categoria_id" name="categoria_id" required><option value="">Escolhe uma coleção</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(old('categoria_id')==$categoria->id)>{{ $categoria->nome }}</option>@endforeach</select>
<label for="nome">Nome do produto</label><input id="nome" name="nome" value="{{ old('nome') }}" required>
<label for="marca">Marca / produtor</label><input id="marca" name="marca" value="{{ old('marca') }}" required>
<label for="preco">Preço sugerido (€)</label><input id="preco" type="number" min="0.01" step="0.01" name="preco" value="{{ old('preco') }}" required>
<label for="descricao">Descrição</label><textarea id="descricao" name="descricao" required>{{ old('descricao') }}</textarea>
<label for="imagem">Imagem do produto</label><input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp" required>
<div class="form-actions"><button type="submit">Enviar sugestão</button></div>
</form>
@endsection
