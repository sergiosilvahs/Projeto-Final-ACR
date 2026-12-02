<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LojaPermissoesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_browse_and_must_sign_in_to_checkout(): void
    {
        $this->criarProduto();

        $this->get(route('produtos.index'))->assertOk();
        $this->get(route('carrinho.checkout'))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_checkout_or_view_customer_purchases(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('carrinho.checkout'))
            ->assertForbidden();

        $this->post(route('carrinho.finalizar'))->assertForbidden();
        $this->get(route('pedidos.index'))->assertForbidden();
    }

    public function test_customer_checkout_records_order_and_decreases_stock(): void
    {
        $user = User::factory()->create();
        $produto = $this->criarProduto(stock: 3);

        $this->actingAs($user)
            ->withSession(['carrinho' => [$produto->id => 2]])
            ->get(route('carrinho.checkout'))
            ->assertOk()
            ->assertSee($produto->nome);

        $resposta = $this->post(route('carrinho.finalizar'))
            ->assertRedirect();

        $pedido = Pedido::with('itens')->sole();

        $this->assertSame($user->id, $pedido->user_id);
        $this->assertSame('25.00', $pedido->total);
        $this->assertCount(1, $pedido->itens);
        $this->assertSame(2, $pedido->itens->first()->quantidade);
        $this->assertDatabaseHas('produtos', ['id' => $produto->id, 'stock' => 1]);
        $resposta->assertSessionMissing('carrinho');

        $this->get(route('pedidos.show', $pedido))
            ->assertOk()
            ->assertSee($pedido->referencia)
            ->assertSee($produto->nome);
        $this->get(route('pedidos.index'))->assertOk()->assertSee($pedido->referencia);
    }

    public function test_customer_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $pedido = Pedido::create([
            'user_id' => $owner->id,
            'referencia' => 'pedido-teste-001',
            'total' => 10,
        ]);

        $this->actingAs($otherUser)
            ->get(route('pedidos.show', $pedido))
            ->assertNotFound();
    }

    public function test_category_detail_shows_its_image_and_related_products(): void
    {
        $produto = $this->criarProduto();

        $this->get(route('categorias.show', $produto->categoria))
            ->assertOk()
            ->assertSee('images/grao-folha/cafe-etiopia.jpg')
            ->assertSee($produto->nome);
    }

    private function criarProduto(int $stock = 3): Produto
    {
        $categoria = Categoria::create([
            'nome' => 'Cafés de origem',
            'descricao' => 'Cafés de pequenos produtores.',
            'imagem_url' => 'images/grao-folha/cafe-etiopia.jpg',
        ]);

        return Produto::create([
            'categoria_id' => $categoria->id,
            'nome' => 'Café de teste',
            'marca' => 'Produtor local',
            'preco' => 12.50,
            'descricao' => 'Café de teste com descrição suficiente.',
            'imagem_url' => 'images/grao-folha/cafe-etiopia.jpg',
            'stock' => $stock,
            'aprovado' => true,
        ]);
    }
}
