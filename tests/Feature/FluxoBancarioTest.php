<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class FluxoBancarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_painel_apresenta_dados_sinteticos_e_formulario_com_csrf(): void
    {
        $this->seed();

        $this->get(route('painel'))
            ->assertOk()
            ->assertSee('R$ 9.500,00')
            ->assertSee('001-1')
            ->assertSee('Somente demonstração');

        $this->get(route('operacoes.deposito.form'))
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    public function test_extrato_filtra_conta_e_tipo_de_movimentacao(): void
    {
        $this->seed();

        $this->get(route('extrato', [
            'conta' => '001-1',
            'tipo' => 'ABERTURA',
        ]))
            ->assertOk()
            ->assertSee('Conta 001-1')
            ->assertSee('Saldo inicial sintético')
            ->assertSee('1 itens');
    }

    public function test_deposito_com_virgula_persiste_saldo_e_movimentacao(): void
    {
        $this->seed();

        $this->post(route('operacoes.deposito'), [
            'conta' => '001-1',
            'valor' => '50,50',
        ])->assertRedirect(route('painel'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('contas', [
            'numero' => '001-1',
            'saldo_centavos' => 155050,
        ]);
        $this->assertDatabaseHas('movimentacoes', [
            'tipo' => 'DEPOSITO',
            'valor_centavos' => 5050,
            'saldo_apos_centavos' => 155050,
        ]);
    }

    public function test_saque_sem_saldo_suficiente_mantem_conta_inalterada(): void
    {
        $this->seed();

        $this->from(route('operacoes.saque.form'))
            ->post(route('operacoes.saque'), [
                'conta' => '001-1',
                'valor' => '5000,00',
            ])
            ->assertRedirect(route('operacoes.saque.form'))
            ->assertSessionHasErrors('operacao');

        $this->assertDatabaseHas('contas', [
            'numero' => '001-1',
            'saldo_centavos' => 150000,
        ]);
        $this->assertDatabaseCount('movimentacoes', 2);
    }

    public function test_transferencia_persiste_debitos_e_creditos_juntos(): void
    {
        $this->seed();

        $this->post(route('operacoes.transferencia'), [
            'origem' => '001-1',
            'destino' => '002-2',
            'valor' => '100,00',
        ])->assertRedirect(route('painel'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('contas', [
            'numero' => '001-1',
            'saldo_centavos' => 140000,
        ]);
        $this->assertDatabaseHas('contas', [
            'numero' => '002-2',
            'saldo_centavos' => 810000,
        ]);
        $this->assertDatabaseCount('movimentacoes', 4);
    }

    public function test_transferencia_com_saldo_insuficiente_nao_altera_nenhuma_conta(): void
    {
        $this->seed();

        $this->from(route('operacoes.transferencia.form'))
            ->post(route('operacoes.transferencia'), [
                'origem' => '001-1',
                'destino' => '002-2',
                'valor' => '5000,00',
            ])
            ->assertRedirect(route('operacoes.transferencia.form'))
            ->assertSessionHasErrors('operacao');

        $this->assertDatabaseHas('contas', [
            'numero' => '001-1',
            'saldo_centavos' => 150000,
        ]);
        $this->assertDatabaseHas('contas', [
            'numero' => '002-2',
            'saldo_centavos' => 800000,
        ]);
        $this->assertDatabaseCount('movimentacoes', 2);
    }

    public function test_cadastro_nao_permite_reutilizar_numero_de_conta(): void
    {
        $this->seed();

        $this->from(route('cadastros'))
            ->post(route('contas.corrente.store'), [
                'cliente_id' => 1,
                'numero' => ' 001-1 ',
                'titular' => 'Ana Silva',
                'saldo_inicial' => '100,00',
                'limite' => '0,00',
                'taxa_mensal' => '0,00',
            ])
            ->assertRedirect(route('cadastros'))
            ->assertSessionHasErrors('operacao');

        $this->assertDatabaseCount('contas', 2);
    }

    public function test_cadastro_cria_cliente_e_conta_poupanca_com_movimentacao_inicial(): void
    {
        $this->seed();

        $this->post(route('clientes.store'), [
            'nome' => 'Marina Costa',
            'cpf' => '11122233344',
        ])->assertRedirect(route('cadastros'))
            ->assertSessionHas('sucesso');

        $clienteId = (int) DB::table('clientes')
            ->where('cpf', '11122233344')
            ->value('id');

        $this->post(route('contas.poupanca.store'), [
            'cliente_id' => $clienteId,
            'numero' => '003-3',
            'titular' => 'Marina Costa',
            'saldo_inicial' => '100,00',
            'taxa_rendimento' => '0.01',
            'dia_aniversario' => 15,
        ])->assertRedirect(route('cadastros'))
            ->assertSessionHas('sucesso');

        $this->assertDatabaseHas('contas', [
            'numero' => '003-3',
            'tipo' => 'POUPANCA',
            'saldo_centavos' => 10000,
            'dia_aniversario' => 15,
        ]);
        $this->assertDatabaseHas('movimentacoes', [
            'tipo' => 'ABERTURA',
            'valor_centavos' => 10000,
            'saldo_apos_centavos' => 10000,
            'descricao' => 'Saldo inicial',
        ]);
    }
}
