@extends('layouts.app')
@section('title', 'Administrar categorias')
@section('content')
<div class="section-head"><div><span class="eyebrow">Área administrativa</span><h2>Categorias</h2></div><a class="button" href="{{ route('admin.categorias.create') }}">+ Nova categoria</a></div>
<div class="card table-wrap"><table><thead><tr><th>Coleção</th><th>Produtos</th><th>Ações</th></tr></thead><tbody>@foreach($categorias as $categoria)<tr><td><strong>{{ $categoria->nome }}</strong></td><td>{{ $categoria->produtos_count }}</td><td><a class="button ghost small" href="{{ route('admin.categorias.edit',$categoria) }}">Editar</a><form method="POST" action="{{ route('admin.categorias.destroy',$categoria) }}" style="display:inline">@csrf @method('DELETE')<button class="danger small" type="submit" onclick="return confirm('Eliminar coleção?')">Eliminar</button></form></td></tr>@endforeach</tbody></table></div><div class="pagination-wrap">{{ $categorias->links() }}</div>
@endsection
