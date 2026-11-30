<?php

namespace Tests\Feature;

use App\Models\Cardapio;
use App\Models\Produto;
use DateTimeImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardapioControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_shows_menus_in_current_and_next_calendar_weeks(): void
    {
        $this->travelTo(new DateTimeImmutable('2026-11-18 12:00:00'));

        $this->criarCardapio('2026-11-15', 'Fora da semana', 'Alimento antigo');
        $this->criarCardapio('2026-11-16', 'Semana atual', 'Arroz');
        $this->criarCardapio('2026-11-29', 'Próxima semana', 'Feijão');
        $this->criarCardapio('2026-11-30', 'Fora do período', 'Alimento futuro');

        $this->get('/cardapios')
            ->assertOk()
            ->assertSee('16/11/2026')
            ->assertSee('Semana atual')
            ->assertSee('Arroz')
            ->assertSee('29/11/2026')
            ->assertSee('Próxima semana')
            ->assertSee('Feijão')
            ->assertDontSee('Fora da semana')
            ->assertDontSee('Fora do período')
            ->assertDontSee('Alimento antigo')
            ->assertDontSee('Alimento futuro');
    }

    public function test_page_renders_when_no_menus_exist_for_the_current_period(): void
    {
        $this->travelTo(new DateTimeImmutable('2026-11-18 12:00:00'));

        $this->get('/cardapios')
            ->assertOk()
            ->assertSee('Cardápios | SESI Refeitório')
            ->assertDontSee('Cardápios cadastrados');
    }

    private function criarCardapio(string $data, string $departamento, ?string $nomeProduto = null): Cardapio
    {
        $cardapio = Cardapio::create([
            'data' => $data,
            'departamento' => $departamento,
        ]);

        if ($nomeProduto !== null) {
            $produto = Produto::create([
                'nome_produto' => $nomeProduto,
                'quatidade_estoque' => '10',
                'unidade_medida' => 'unidades',
                'data_validade' => '2030-01-01 00:00:00',
            ]);

            $cardapio->produtos()->attach($produto);
        }

        return $cardapio;
    }
}
