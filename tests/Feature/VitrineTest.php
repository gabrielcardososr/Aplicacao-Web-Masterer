<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VitrineTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_e_busca_produtos()
    {
        $this->get(route('homePage'))->assertOk()
            ->assertSee('Moletom Cinza')->assertSee('Sapato Social');

        $this->get(route('homePage', ['search-product' => 'moletom']))
            ->assertSee('Moletom Cinza')->assertDontSee('Sapato Social');
    }

    public function test_filtra_por_categoria()
    {
        $sapatos = Category::where('name', 'SAPATOS')->firstOrFail();
        $calcas = Category::where('name', 'CALÇAS')->firstOrFail();

        $this->get(route('homePage', ['category_id' => $sapatos->id]))
            ->assertSee('Sapato Social')->assertDontSee('Moletom Cinza');

        // Categoria sem produtos não deve mostrar a loja inteira.
        $this->get(route('homePage', ['category_id' => $calcas->id]))
            ->assertSee('Nenhum produto encontrado')->assertDontSee('Moletom Cinza');
    }

    public function test_pagina_do_produto_abre()
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home.produto', Product::firstOrFail()->id))
            ->assertOk()->assertSee('Moletom Cinza');
    }
}
