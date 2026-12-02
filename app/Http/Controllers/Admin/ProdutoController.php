<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ArmazenamentoImagem;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        return view('admin.produtos.index', ['produtos' => Produto::with('categoria')->latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.produtos.create', ['categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function store(Request $request, ArmazenamentoImagem $imagens)
    {
        $dados = $this->validar($request);
        $dados['imagem_url'] = $imagens->guardar($request->file('imagem'), 'produtos');
        unset($dados['imagem']);
        Produto::create($dados);
        return redirect()->route('admin.produtos.index')->with('status', 'Produto criado com sucesso.');
    }

    public function edit(Produto $produto)
    {
        return view('admin.produtos.edit', ['produto' => $produto, 'categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function update(Request $request, Produto $produto, ArmazenamentoImagem $imagens)
    {
        $dados = $this->validar($request, false);
        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = $imagens->guardar($request->file('imagem'), 'produtos');
        }
        unset($dados['imagem']);
        $produto->update($dados);
        return redirect()->route('admin.produtos.index')->with('status', 'Produto atualizado com sucesso.');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('admin.produtos.index')->with('status', 'Produto eliminado com sucesso.');
    }

    private function validar(Request $request, bool $imagemObrigatoria = true): array
    {
        $dados = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nome' => 'required|min:2|max:180',
            'marca' => 'required|min:2|max:120',
            'preco' => 'required|numeric|min:0.01',
            'descricao' => 'required|min:10|max:10000',
            'stock' => 'required|integer|min:0',
            'aprovado' => 'sometimes|boolean',
            'imagem' => ($imagemObrigatoria ? 'required|' : 'nullable|').'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'categoria_id.required' => 'Seleciona uma categoria.',
            'nome.required' => 'Indica o nome do produto.',
            'marca.required' => 'Indica a marca ou produtor.',
            'preco.required' => 'Indica o preço.',
            'descricao.required' => 'Escreve uma descrição.',
            'stock.required' => 'Indica a quantidade em stock.',
            'imagem.required' => 'Adiciona uma imagem do produto.',
            'imagem.image' => 'O ficheiro tem de ser uma imagem.',
            'imagem.max' => 'A imagem não pode ultrapassar 2 MB.',
        ]);
        $dados['aprovado'] = $request->boolean('aprovado');
        return $dados;
    }
}
