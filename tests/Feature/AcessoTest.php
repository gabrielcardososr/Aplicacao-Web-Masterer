<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcessoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cadastro_nao_cria_administrador()
    {
        $this->post(route('signup'), [
            'name' => 'Alguém',
            'email' => 'admin@masterer.com',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
        ])->assertRedirect(route('login'));

        $this->assertEmpty(User::where('email', 'admin@masterer.com')->firstOrFail()->is_admin);
    }

    public function test_cadastro_recusa_email_repetido()
    {
        $usuario = User::factory()->create();

        $this->post(route('signup'), [
            'name' => 'Outro',
            'email' => $usuario->email,
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
        ])->assertSessionHasErrors('email');
    }

    public function test_perfil_so_abre_para_o_proprio_usuario()
    {
        $dono = User::factory()->create();
        $outro = User::factory()->create();

        $this->get(route('profile', $dono->id))->assertRedirect(route('login'));
        $this->actingAs($outro)->get(route('profile', $dono->id))->assertForbidden();
        $this->actingAs($dono)->get(route('profile', $dono->id))->assertOk();
        $this->actingAs($outro)->get(route('deleteProfile', $dono->id))->assertForbidden();
        $this->actingAs($outro)->post(route('deleteUser', $dono->id), [
            'email' => $dono->email,
            'password' => 'password',
        ])->assertForbidden();
        $this->assertNotNull($dono->fresh());
    }

    public function test_area_administrativa_e_restrita()
    {
        $this->get(route('product.index'))->assertRedirect(route('homePage'));
        $this->actingAs(User::factory()->create())
            ->get(route('product.index'))->assertRedirect(route('homePage'));
        $this->actingAs(User::factory()->create(['is_admin' => 1]))
            ->get(route('product.index'))->assertOk();
    }

    public function test_recuperar_senha_de_email_desconhecido_nao_da_erro()
    {
        $this->post(route('reset'), ['email' => 'ninguem@exemplo.com'])
            ->assertRedirect(route('login'));
    }
}
