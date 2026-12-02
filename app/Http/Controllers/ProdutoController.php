<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->string('sort')->toString(), ['nome', 'preco', 'created_at'], true)
            ? $request->string('sort')->toString()
            : 'nome';
        $dir = $request->string('dir')->toString() === 'desc' ? 'desc' : 'asc';

        $produtos = Produto::aprovados()
            ->where('stock', '>', 0)
            ->when($request->filled('categoria'), fn ($query) => $query->where('categoria_id', $request->integer('categoria')))
            ->when($request->filled('q'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('nome', 'like', '%'.$request->string('q').'%')
                    ->orWhere('marca', 'like', '%'.$request->string('q').'%');
            }))
            ->with('categoria')
            ->orderBy($sort, $dir)
            ->paginate(12)
            ->withQueryString();

        return view('produtos.index', [
            'produtos' => $produtos,
            'categorias' => Categoria::orderBy('nome')->get(),
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }

    public function show(Produto $produto)
    {
        abort_unless($produto->aprovado, 404);
        $relacionados = $produto->categoria->produtos()
            ->aprovados()
            ->where('stock', '>', 0)
            ->whereKeyNot($produto->id)
            ->take(4)
            ->get();

        return view('produtos.show', compact('produto', 'relacionados'));
    }
}
