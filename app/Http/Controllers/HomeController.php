<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;

class HomeController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount([
            'produtos' => fn ($query) => $query->aprovados()->where('stock', '>', 0),
        ])->orderBy('nome')->get();

        return view('home', [
            'categorias' => $categorias,
            'totalProdutos' => Produto::aprovados()->where('stock', '>', 0)->count(),
        ]);
    }
}
