<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ArmazenamentoImagem;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('admin.categorias.index', ['categorias' => Categoria::withCount('produtos')->orderBy('nome')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request, ArmazenamentoImagem $imagens)
    {
        $dados = $this->validar($request);
        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = $imagens->guardar($request->file('imagem'), 'categorias');
        }
        unset($dados['imagem']);
        Categoria::create($dados);
        return redirect()->route('admin.categorias.index')->with('status', 'Categoria criada com sucesso.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria, ArmazenamentoImagem $imagens)
    {
        $dados = $this->validar($request, $categoria);
        if ($request->hasFile('imagem')) {
            $dados['imagem_url'] = $imagens->guardar($request->file('imagem'), 'categorias');
        }
        unset($dados['imagem']);
        $categoria->update($dados);
        return redirect()->route('admin.categorias.index')->with('status', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('admin.categorias.index')->with('status', 'Categoria eliminada com sucesso.');
    }

    private function validar(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nome' => ['required', 'min:2', 'max:80', Rule::unique('categorias', 'nome')->ignore($categoria?->id)],
            'descricao' => 'nullable|min:5',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
