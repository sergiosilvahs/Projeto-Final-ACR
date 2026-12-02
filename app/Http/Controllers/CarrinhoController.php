<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function index(Request $request)
    {
        $carrinho = session('carrinho', []);

        $produtos = Produto::aprovados()
            ->where('stock', '>', 0)
            ->with('categoria')
            ->whereIn('id', array_keys($carrinho))
            ->get();

        if ($produtos->count() !== count($carrinho)) {
            $carrinho = array_intersect_key($carrinho, array_fill_keys($produtos->modelKeys(), true));
            $request->session()->put('carrinho', $carrinho);
            $request->session()->flash('status', 'Os produtos que deixaram de estar disponíveis foram removidos do carrinho.');
        }

        $total = $produtos->sum(fn (Produto $produto) => (float) $produto->preco * (int) $carrinho[$produto->id]);
        return view('carrinho.index', compact('produtos', 'carrinho', 'total'));
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $carrinho = $request->session()->get('carrinho', []);
        $produtos = Produto::aprovados()
            ->where('stock', '>', 0)
            ->with('categoria')
            ->whereIn('id', array_keys($carrinho))
            ->orderBy('id')
            ->get();

        if ($produtos->isEmpty() || $produtos->count() !== count($carrinho)) {
            return redirect()->route('carrinho.index')
                ->withErrors(['carrinho' => 'O carrinho está vazio ou contém produtos indisponíveis.']);
        }

        foreach ($produtos as $produto) {
            if ((int) ($carrinho[$produto->id] ?? 0) > $produto->stock) {
                return redirect()->route('carrinho.index')
                    ->withErrors(['carrinho' => 'A quantidade de "'.$produto->nome.'" excede o stock disponível.']);
            }
        }

        $total = $produtos->sum(fn (Produto $produto) => (float) $produto->preco * (int) $carrinho[$produto->id]);

        return view('carrinho.checkout', compact('produtos', 'carrinho', 'total'));
    }

    public function adicionar(Produto $produto)
    {
        abort_unless($produto->aprovado && $produto->stock > 0, 404);
        $carrinho = session('carrinho', []);
        $quantidade = (int) ($carrinho[$produto->id] ?? 0);
        if ($quantidade >= $produto->stock) {
            return back()->withErrors(['carrinho' => 'Não há mais unidades deste produto disponíveis.']);
        }
        $carrinho[$produto->id] = $quantidade + 1;
        session(['carrinho' => $carrinho]);
        return back()->with('status', 'Produto adicionado ao carrinho.');
    }

    public function atualizar(Request $request, Produto $produto)
    {
        $dados = $request->validate(['quantidade' => 'required|integer|min:1|max:99']);
        if ($dados['quantidade'] > $produto->stock) {
            return back()->withErrors(['carrinho' => 'A quantidade pedida excede o stock disponível.']);
        }
        $carrinho = session('carrinho', []);
        $carrinho[$produto->id] = $dados['quantidade'];
        session(['carrinho' => $carrinho]);
        return back()->with('status', 'Carrinho atualizado.');
    }

    public function remover(Produto $produto)
    {
        $carrinho = session('carrinho', []);
        unset($carrinho[$produto->id]);
        session(['carrinho' => $carrinho]);
        return back()->with('status', 'Produto removido do carrinho.');
    }

    public function finalizar(Request $request): RedirectResponse
    {
        $carrinho = $request->session()->get('carrinho', []);
        if (! count($carrinho)) {
            return redirect()->route('carrinho.index')->withErrors(['carrinho' => 'O carrinho está vazio.']);
        }

        $resultado = DB::transaction(function () use ($request, $carrinho): array {
            $produtos = Produto::aprovados()
                ->whereIn('id', array_map('intval', array_keys($carrinho)))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($produtos->count() !== count($carrinho)) {
                return ['erro' => 'Um ou mais produtos do carrinho já não estão disponíveis.'];
            }

            $itens = [];
            $totalEmCentimos = 0;
            foreach ($carrinho as $id => $quantidade) {
                $produto = $produtos->get((int) $id);
                $quantidade = filter_var($quantidade, FILTER_VALIDATE_INT);

                if (! $produto || $quantidade === false || $quantidade < 1) {
                    return ['erro' => 'O carrinho contém um produto ou uma quantidade inválida.'];
                }

                if ($quantidade > $produto->stock) {
                    return ['erro' => 'O stock de "'.$produto->nome.'" foi alterado. Atualiza o carrinho.'];
                }

                $itens[] = [
                    'produto' => $produto,
                    'quantidade' => $quantidade,
                ];
                $totalEmCentimos += (int) round((float) $produto->preco * 100) * $quantidade;
            }

            $pedido = Pedido::create([
                'user_id' => $request->user()->id,
                'referencia' => (string) Str::uuid(),
                'total' => number_format($totalEmCentimos / 100, 2, '.', ''),
            ]);

            foreach ($itens as $item) {
                /** @var Produto $produto */
                $produto = $item['produto'];
                $quantidade = $item['quantidade'];

                $pedido->itens()->create([
                    'produto_id' => $produto->id,
                    'nome_produto' => $produto->nome,
                    'marca' => $produto->marca,
                    'quantidade' => $quantidade,
                    'preco_unitario' => $produto->preco,
                ]);
                $produto->decrement('stock', $quantidade);
            }

            return ['pedido' => $pedido];
        });

        if (isset($resultado['erro'])) {
            return redirect()->route('carrinho.index')->withErrors(['carrinho' => $resultado['erro']]);
        }

        $request->session()->forget('carrinho');

        return redirect()->route('pedidos.show', $resultado['pedido'])
            ->with('status', 'Pedido registado. Este checkout demonstrativo não processa pagamentos.');
    }
}
