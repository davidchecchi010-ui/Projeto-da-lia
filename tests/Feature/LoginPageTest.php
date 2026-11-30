<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_displays_login_with_navigation(): void
    {
        $response = $this->get('/');

        $response->assertViewIs('login')
            ->assertSee('E-mail')
            ->assertSee('Senha')
            ->assertSee('Lembrar')
            ->assertSee('Entrar');
    }

    public function test_login_url_displays_login_with_navigation(): void
    {
        $response = $this->get('/login');

        $response->assertViewIs('login')
            ->assertSee('E-mail')
            ->assertSee('Senha')
            ->assertSee('Lembrar')
            ->assertSee('Entrar');
    }

    public function test_old_registration_url_displays_the_registration_form(): void
    {
        $this->get('/cadastro_usuario')
            ->assertOk()
            ->assertSee(route('cadastro.store'), false)
            ->assertSee('Criar conta e entrar');
    }

    public function test_login_page_has_a_link_to_create_an_account(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee(route('cadastro'), false)
            ->assertSee('Criar conta gratuita');
    }

    public function test_login_page_displays_fields_and_registered_users_in_order(): void
    {
        $response = $this->get('/login');

        $response->assertSee('name="email"', false)
            ->assertSee('name="telefone"', false)
            ->assertSee('name="cargo"', false)
            ->assertSee('name="senha"', false)
            ->assertSee('Aluno')
            ->assertSee('Cozinheira')
            ->assertSee('Funcionário')
            ->assertSee('Administrador')
            ->assertSee('Usuários cadastrados')
            ->assertSee('David Checchi')
            ->assertSee('Vinicius Tardelli')
            ->assertSee('Gabriel Schitini');

        $html = $response->getContent();
        $markers = [
            'for="email"',
            'for="telefone"',
            'for="cargo"',
            'for="senha"',
            'for="lembrar"',
            'class="btn-entrar"',
            'Usuários cadastrados',
            'Criar conta gratuita',
        ];
        $positions = [];

        foreach ($markers as $marker) {
            $position = strpos($html, $marker);
            $this->assertNotFalse($position, "Expected to find {$marker} in the login page.");
            $positions[] = $position;
        }

        $sortedPositions = $positions;
        sort($sortedPositions);

        $this->assertSame($positions, $sortedPositions);
    }

    public function test_failed_login_shows_a_visible_link_to_create_an_account(): void
    {
        $this->followingRedirects()
            ->post('/login', [
                'email' => 'nao-cadastrado@example.com',
                'senha' => 'senha-segura',
            ])
            ->assertSee('Email ou senha incorretos.')
            ->assertSee('crie sua conta aqui')
            ->assertSee(route('cadastro'), false);
    }
}
