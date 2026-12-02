<?php
namespace App\Http\Controllers;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('categorias.index', [
            'categorias' => Categoria::withCount([
                'produtos' => fn ($query) => $query->aprovados()->where('stock', '>', 0),
            ])->orderBy('nome')->get(),
        ]);
    }

    public function show(Categoria $categoria)
    {
        return view('categorias.show', [
            'categoria' => $categoria,
            'produtos' => $categoria->produtos()
                ->aprovados()
                ->where('stock', '>', 0)
                ->orderBy('nome')
                ->get(),
        ]);
    }
}
