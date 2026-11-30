<?php

namespace Tests\Feature;

use App\Models\Admins;
use App\Models\Funcionario;
use App\Models\Usuario;
use App\Models\usuarioToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FuncionarioControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_view_edit_and_delete_a_funcionario(): void
    {
        $this->acessarComoAdmin();

        $this->get(route('funcionario'))
            ->assertOk()
            ->assertSee('Ainda não há funcionários cadastrados');

        $this->get(route('funcionarios.index'))
            ->assertOk()
            ->assertSee('Ainda não há funcionários cadastrados');

        $this->get(route('funcionarios.create'))
            ->assertOk()
            ->assertSee('Cadastrar funcionário');

        $this->post(route('funcionarios.store'), [
            'nome' => 'Maria Silva',
            'email' => 'maria@example.com',
            'telefone' => '11999990000',
            'cargo' => 'Cozinheira',
        ])->assertRedirect();

        $funcionario = Funcionario::query()->where('email', 'maria@example.com')->firstOrFail();
        $this->assertDatabaseHas('funcionario', [
            'id' => $funcionario->id,
            'nome' => 'Maria Silva',
            'cargo' => 'Cozinheira',
        ]);

        $this->get(route('funcionarios.show', $funcionario))
            ->assertOk()
            ->assertSee('Maria Silva')
            ->assertSee('maria@example.com');

        $this->get(route('funcionarios.edit', $funcionario))
            ->assertOk()
            ->assertSee('value="Maria Silva"', false);

        $this->put(route('funcionarios.update', $funcionario), [
            'nome' => 'Maria Souza',
            'email' => 'maria.souza@example.com',
            'telefone' => '11988880000',
            'cargo' => 'Nutricionista',
        ])->assertRedirect(route('funcionarios.show', $funcionario));

        $this->assertDatabaseHas('funcionario', [
            'id' => $funcionario->id,
            'nome' => 'Maria Souza',
            'email' => 'maria.souza@example.com',
            'cargo' => 'Nutricionista',
        ]);

        $this->delete(route('funcionarios.destroy', $funcionario))
            ->assertRedirect(route('funcionario'));

        $this->assertDatabaseMissing('funcionario', [
            'id' => $funcionario->id,
        ]);
    }

    public function test_funcionario_form_rejects_invalid_data_without_creating_a_record(): void
    {
        $this->acessarComoAdmin();

        $this->from(route('funcionarios.create'))
            ->post(route('funcionarios.store'), [
                'nome' => '',
                'email' => 'email-invalido',
                'telefone' => '',
                'cargo' => '',
            ])
            ->assertRedirect(route('funcionarios.create'))
            ->assertSessionHasErrors(['nome', 'email', 'telefone', 'cargo']);

        $this->assertDatabaseCount('funcionario', 0);
    }

    public function test_guest_is_redirected_to_login_before_opening_funcionario_forms(): void
    {
        $this->get(route('funcionarios.create'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_manage_funcionarios(): void
    {
        $this->acessarComoUsuario();

        $this->get(route('funcionarios.create'))->assertForbidden();

        $this->post(route('funcionarios.store'), [
            'nome' => 'Pessoa não autorizada',
            'email' => 'nao-autorizada@example.com',
            'telefone' => '11999990000',
            'cargo' => 'Visitante',
        ])->assertForbidden();

        $this->assertDatabaseCount('funcionario', 0);
    }

    public function test_admin_can_delete_funcionario_through_the_existing_api(): void
    {
        $token = $this->acessarComoAdmin();
        $funcionario = Funcionario::create([
            'nome' => 'João Souza',
            'email' => 'joao@example.com',
            'telefone' => '11999990000',
            'cargo' => 'Auxiliar',
        ]);

        $this->withToken($token)
            ->deleteJson('/api/deletar_funcionario', ['id' => $funcionario->id])
            ->assertOk()
            ->assertJsonPath('erro', 'n');

        $this->assertDatabaseMissing('funcionario', [
            'id' => $funcionario->id,
        ]);
    }

    public function test_funcionario_details_escape_untrusted_text(): void
    {
        $this->acessarComoAdmin();
        $funcionario = Funcionario::create([
            'nome' => '<script>alert(1)</script>',
            'email' => 'pessoa@example.com',
            'telefone' => '11999990000',
            'cargo' => 'Auxiliar',
        ]);

        $this->get(route('funcionarios.show', $funcionario))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    private function acessarComoAdmin(): string
    {
        return $this->criarSessao(true);
    }

    private function acessarComoUsuario(): string
    {
        return $this->criarSessao(false);
    }

    private function criarSessao(bool $ehAdmin): string
    {
        $usuario = Usuario::create([
            'nome' => 'Usuario de teste',
            'email' => $ehAdmin ? 'admin@example.com' : 'usuario@example.com',
            'senha' => Hash::make('senha-segura'),
            'cpf' => $ehAdmin ? '123.456.789-01' : '987.654.321-00',
            'data_nascimento' => '2000-01-01',
        ]);

        if ($ehAdmin) {
            Admins::create([
                'usuario_id' => $usuario->id,
                'nivelAcesso' => 'admin',
            ]);
        }

        $token = usuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => $ehAdmin ? str_repeat('a', 64) : str_repeat('b', 64),
            'valido_ate' => now()->addHour(),
        ])->token;

        $this->withCookie('usuario_id', (string) $usuario->id)
            ->withCookie('token', $token);

        return $token;
    }
}
