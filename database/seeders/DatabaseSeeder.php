<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\TipoMovimentacao;
use App\Infrastructure\Persistence\Eloquent\ClienteRegistro;
use App\Infrastructure\Persistence\Eloquent\ContaRegistro;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(static function (): void {
            $ana = ClienteRegistro::query()->firstOrCreate(
                ['cpf' => '123.456.789-00'],
                ['nome' => 'Ana Silva'],
            );
            $carlos = ClienteRegistro::query()->firstOrCreate(
                ['cpf' => '987.654.321-00'],
                ['nome' => 'Carlos Lima'],
            );
            $contaCorrente = ContaRegistro::query()->firstOrCreate(
                ['numero' => '001-1'],
                [
                    'cliente_id' => $ana->getKey(),
                    'titular' => 'Ana Silva',
                    'tipo' => 'CORRENTE',
                    'saldo_centavos' => 150000,
                    'limite_centavos' => 50000,
                    'taxa_mensal_centavos' => 1250,
                ],
            );
            $contaPoupanca = ContaRegistro::query()->firstOrCreate(
                ['numero' => '002-2'],
                [
                    'cliente_id' => $carlos->getKey(),
                    'titular' => 'Carlos Lima',
                    'tipo' => 'POUPANCA',
                    'saldo_centavos' => 800000,
                    'taxa_rendimento' => '0.005',
                    'dia_aniversario' => 10,
                ],
            );

            foreach ([$contaCorrente, $contaPoupanca] as $conta) {
                if ($conta->movimentacoes()->exists()) {
                    continue;
                }

                $saldoInicial = Dinheiro::deCentavos(
                    (int) $conta->getAttribute('saldo_centavos'),
                );
                $conta->movimentacoes()->create([
                    'data_hora' => now(),
                    'tipo' => TipoMovimentacao::ABERTURA->value,
                    'valor_centavos' => $saldoInicial->centavos(),
                    'saldo_apos_centavos' => $saldoInicial->centavos(),
                    'descricao' => 'Saldo inicial sintético',
                ]);
            }
        });
    }
}
