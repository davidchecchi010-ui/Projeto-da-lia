<?php

namespace Tests\Feature;

use App\Models\Admins;
use App\Models\Usuario;
use App\Models\usuarioToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RouteAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login_from_private_pages(): void
    {
        foreach ([
            '/home',
            '/falar-com-a-cozinha',
            '/troca-almoco',
            '/fale_com_a_lia',
            '/solicitacao-de-troca',
            '/teste',
            '/funcionario',
        ] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }

    public function test_regular_user_sees_user_content_and_cannot_open_admin_page(): void
    {
        $usuario = $this->criarUsuario('usuario@example.com');
        $token = $this->criarToken($usuario);

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token)
            ->get('/home')
            ->assertOk()
            ->assertSee('id="area-usuario"', false)
            ->assertDontSee('id="area-admin"', false);

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token)
            ->get('/funcionario')
            ->assertForbidden();
    }

    public function test_authenticated_user_can_open_all_regular_private_pages(): void
    {
        $usuario = $this->criarUsuario('usuario@example.com');
        $token = $this->criarToken($usuario);

        foreach ([
            '/home',
            '/falar-com-a-cozinha',
            '/troca-almoco',
            '/fale_com_a_lia',
            '/solicitacao-de-troca',
            '/teste',
        ] as $path) {
            $this->withCookie('usuario_id', (string) $usuario->id)
                ->withCookie('token', $token)
                ->get($path)
                ->assertOk();
        }
    }

    public function test_admin_sees_admin_content_and_can_open_admin_page(): void
    {
        $usuario = $this->criarUsuario('admin@example.com');
        $token = $this->criarToken($usuario);

        Admins::create([
            'usuario_id' => $usuario->id,
            'nivelAcesso' => 'admin',
        ]);

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token)
            ->get('/home')
            ->assertOk()
            ->assertSee('id="area-admin"', false)
            ->assertDontSee('id="area-usuario"', false);

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token)
            ->get('/funcionario')
            ->assertOk();
    }

    public function test_login_accepts_email_with_different_letter_case(): void
    {
        $usuario = $this->criarUsuario('david@example.com');

        $response = $this->post('/login', [
            'email' => '  DAVID@EXAMPLE.COM  ',
            'senha' => 'senha-segura',
            'lembrar' => 'on',
        ]);

        $response->assertRedirect(route('home'))
            ->assertCookie('usuario_id', (string) $usuario->id)
            ->assertCookie('token');
        $this->assertDatabaseHas('usuario_token', [
            'usuario_id' => $usuario->id,
        ]);
    }

    public function test_login_cookies_are_secure_only_over_https(): void
    {
        $this->criarUsuario('david@example.com');

        $httpResponse = $this->post('/login', [
            'email' => 'david@example.com',
            'senha' => 'senha-segura',
        ]);
        $httpsResponse = $this->post('https://localhost/login', [
            'email' => 'david@example.com',
            'senha' => 'senha-segura',
        ]);

        $httpCookieSecurity = collect($httpResponse->headers->getCookies())
            ->mapWithKeys(fn ($cookie): array => [$cookie->getName() => $cookie->isSecure()]);
        $httpsCookieSecurity = collect($httpsResponse->headers->getCookies())
            ->mapWithKeys(fn ($cookie): array => [$cookie->getName() => $cookie->isSecure()]);

        $this->assertFalse($httpCookieSecurity['usuario_id']);
        $this->assertFalse($httpCookieSecurity['token']);
        $this->assertTrue($httpsCookieSecurity['usuario_id']);
        $this->assertTrue($httpsCookieSecurity['token']);
    }

    public function test_new_account_is_created_and_sent_to_home(): void
    {
        $response = $this->post('/cadastro', [
            'nome' => 'Novo Usuario',
            'email' => 'novo@example.com',
            'cpf' => '123.456.789-10',
            'data_nascimento' => '2000-01-01',
            'senha' => 'senha-segura',
            'senha_confirmation' => 'senha-segura',
        ]);

        $usuario = Usuario::where('email', 'novo@example.com')->firstOrFail();

        $response->assertRedirect(route('home'))
            ->assertCookie('usuario_id', (string) $usuario->id)
            ->assertCookie('token');
        $this->assertDatabaseHas('usuario_token', [
            'usuario_id' => $usuario->id,
        ]);

        $token = usuarioToken::where('usuario_id', $usuario->id)->value('token');

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token)
            ->get('/home')
            ->assertOk()
            ->assertSee('Bem-vindo, Novo Usuario!')
            ->assertSee('id="area-usuario"', false)
            ->assertDontSee('id="area-admin"', false);
    }

    public function test_registration_with_different_passwords_shows_an_error_and_does_not_create_an_account(): void
    {
        $this->from('/cadastro')
            ->post('/cadastro', [
                'nome' => 'Novo Usuario',
                'email' => 'novo@example.com',
                'cpf' => '123.456.789-10',
                'data_nascimento' => '2000-01-01',
                'senha' => 'senha-segura',
                'senha_confirmation' => 'outra-senha',
            ])
            ->assertRedirect('/cadastro')
            ->assertSessionHasErrors([
                'senha' => 'As senhas não conferem.',
            ]);

        $this->assertDatabaseMissing('usuario', [
            'email' => 'novo@example.com',
        ]);
    }

    public function test_api_admin_route_rejects_requests_without_a_token(): void
    {
        $this->getJson('/api/listar_funcionarios')
            ->assertUnauthorized()
            ->assertJsonPath('erro', 's');
    }

    public function test_admin_can_access_api_admin_route_with_the_bearer_token_from_login(): void
    {
        $usuario = $this->criarUsuario('admin@example.com');
        Admins::create([
            'usuario_id' => $usuario->id,
            'nivelAcesso' => 'admin',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'senha' => 'senha-segura',
        ])->assertOk();
        $token = $login->json('token');
        $this->assertIsString($token);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/listar_funcionarios')
            ->assertOk()
            ->assertJsonPath('erro', 'n');
    }

    public function test_regular_user_cannot_access_api_admin_route_with_a_valid_bearer_token(): void
    {
        $usuario = $this->criarUsuario('usuario@example.com');
        $token = $this->criarToken($usuario);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/listar_funcionarios')
            ->assertForbidden()
            ->assertJsonPath('erro', 's');
    }

    public function test_api_admin_route_rejects_an_expired_bearer_token(): void
    {
        $usuario = $this->criarUsuario('usuario@example.com');
        $token = usuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => str_repeat('b', 64),
            'valido_ate' => now()->subMinute(),
        ])->token;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/listar_funcionarios')
            ->assertUnauthorized()
            ->assertJsonPath('erro', 's');
    }

    private function criarUsuario(string $email): Usuario
    {
        return Usuario::create([
            'nome' => 'David Checchi',
            'email' => $email,
            'senha' => Hash::make('senha-segura'),
            'cpf' => $email === 'admin@example.com' ? '123.456.789-01' : '987.654.321-00',
            'data_nascimento' => '2000-01-01',
        ]);
    }

    private function criarToken(Usuario $usuario): string
    {
        return usuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => str_repeat('a', 64),
            'valido_ate' => now()->addHour(),
        ])->token;
    }
}
