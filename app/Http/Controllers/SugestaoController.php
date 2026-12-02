<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use App\Services\ArmazenamentoImagem;
use Illuminate\Http\Request;

class SugestaoController extends Controller
{
    public function create()
    {
        return view('sugestoes.create', [
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request, ArmazenamentoImagem $imagens)
    {
        $dados = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nome' => 'required|min:2|max:180',
            'marca' => 'required|min:2|max:120',
            'preco' => 'required|numeric|min:0.01',
            'descricao' => 'required|min:10|max:10000',
            'imagem' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $dados['imagem_url'] = $imagens->guardar($request->file('imagem'), 'produtos');
        unset($dados['imagem']);
        $dados['stock'] = 0;
        $dados['aprovado'] = false;
        Produto::create($dados);
        return redirect()->route('home')->with('status', 'Sugestão enviada. A equipa irá analisá-la.');
    }
}
