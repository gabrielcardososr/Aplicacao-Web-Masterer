<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SaleOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarrinhoTest extends TestCase
{
    use RefreshDatabase;

    private function adicionar(Product $produto, int $vezes = 1): Order
    {
        for ($i = 0; $i < $vezes; $i++) {
            $this->post(route('carrinho.adicionar'), ['id' => $produto->id])
                ->assertRedirect(route('carrinho.index'));
        }

        return Order::where('user_id', auth()->id())->where('status', 'reservado')->firstOrFail();
    }

    public function test_visitante_precisa_fazer_login()
    {
        $this->get(route('carrinho.index'))->assertRedirect(route('login'));
    }

    public function test_soma_os_itens_do_carrinho()
    {
        $this->actingAs(User::factory()->create());
        $moletom = Product::where('name', 'Moletom Cinza')->firstOrFail();
        $sapato = Product::where('name', 'Sapato Social')->firstOrFail();

        $this->adicionar($moletom, 2);
        $this->adicionar($sapato);

        $this->assertSame(1, Order::count());

        // 134,00 e 300,00 são os totais de cada linha; 434,00 é o total do pedido.
        $this->get(route('carrinho.index'))
            ->assertOk()
            ->assertSee('R$ 300,00')
            ->assertSee('<td>R$ 134,00</td>', false)
            ->assertSee('<span class="col 12 m2 s2"> R$ 434,00</span>', false)
            ->assertDontSee('<td>R$ 434,00', false);
    }

    public function test_remove_um_item_e_depois_o_pedido_vazio()
    {
        $this->actingAs(User::factory()->create());
        $produto = Product::firstOrFail();
        $pedido = $this->adicionar($produto, 2);
        $dados = ['order_id' => $pedido->id, 'product_id' => $produto->id, 'item' => 1];

        $this->delete(route('carrinho.remover'), $dados);
        $this->assertSame(1, SaleOrder::count());

        $this->delete(route('carrinho.remover'), $dados);
        $this->assertSame(0, SaleOrder::count());
        $this->assertSame(0, Order::count());
    }

    public function test_conclui_e_cancela_a_compra()
    {
        $this->actingAs(User::factory()->create());
        $pedido = $this->adicionar(Product::firstOrFail(), 2);

        $this->post(route('carrinho.concluir'), ['order_id' => $pedido->id])
            ->assertRedirect(route('carrinho.compras'));
        $this->assertSame('pago', $pedido->fresh()->status);

        $itens = SaleOrder::pluck('id');
        $this->post(route('carrinho.cancelar'), ['order_id' => $pedido->id, 'id' => [$itens[0]]]);
        $this->assertSame('pago', $pedido->fresh()->status);

        $this->post(route('carrinho.cancelar'), ['order_id' => $pedido->id, 'id' => [$itens[1]]]);
        $this->assertSame('cancelado', $pedido->fresh()->status);

        $this->get(route('carrinho.compras'))->assertOk();
    }

    public function test_nao_conclui_pedido_de_outro_usuario()
    {
        $this->actingAs(User::factory()->create());
        $pedido = $this->adicionar(Product::firstOrFail());

        $this->actingAs(User::factory()->create());
        $this->post(route('carrinho.concluir'), ['order_id' => $pedido->id]);

        $this->assertSame('reservado', $pedido->fresh()->status);
    }
}
