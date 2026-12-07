<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Application\Contracts\ContaRepositorio;
use App\Application\ReadModels\AtividadeRecente;
use App\Domain\Bancario\Conta;
use App\Domain\Bancario\ContaCorrente;
use App\Domain\Bancario\ContaPoupanca;
use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\Movimentacao;
use App\Domain\Bancario\OperacaoBancariaException;
use App\Domain\Bancario\Taxa;
use App\Domain\Bancario\TipoMovimentacao;
use DateTimeImmutable;

final class ContaRepositorioEloquent implements ContaRepositorio
{
    public function criarCorrente(int $clienteId, ContaCorrente $conta): void
    {
        $registro = ContaRegistro::query()->create([
            'cliente_id' => $clienteId,
            'numero' => $conta->numero(),
            'titular' => $conta->titular(),
            'tipo' => 'CORRENTE',
            'saldo_centavos' => $conta->saldo()->centavos(),
            'limite_centavos' => $conta->limite()->centavos(),
            'taxa_mensal_centavos' => $conta->taxaMensal()->centavos(),
        ]);

        $this->gravarMovimentacoes($registro, $conta->movimentacoes());
    }

    public function criarPoupanca(int $clienteId, ContaPoupanca $conta): void
    {
        $registro = ContaRegistro::query()->create([
            'cliente_id' => $clienteId,
            'numero' => $conta->numero(),
            'titular' => $conta->titular(),
            'tipo' => 'POUPANCA',
            'saldo_centavos' => $conta->saldo()->centavos(),
            'taxa_rendimento' => (string) $conta->taxaRendimento()->valor(),
            'dia_aniversario' => $conta->diaAniversario(),
        ]);

        $this->gravarMovimentacoes($registro, $conta->movimentacoes());
    }

    public function numeroExiste(string $numero): bool
    {
        return ContaRegistro::query()->where('numero', trim($numero))->exists();
    }

    public function buscar(string $numero): ?Conta
    {
        $registro = ContaRegistro::query()->where('numero', trim($numero))->first();

        return $registro === null ? null : $this->reconstituir($registro);
    }

    public function salvar(Conta $conta, array $movimentacoes): void
    {
        $registro = ContaRegistro::query()->where('numero', $conta->numero())->first();

        if ($registro === null) {
            throw new OperacaoBancariaException('Conta não encontrada.');
        }

        $registro->setAttribute('saldo_centavos', $conta->saldo()->centavos());
        $registro->save();
        $this->gravarMovimentacoes($registro, $movimentacoes);
    }

    public function listar(): array
    {
        return array_values(ContaRegistro::query()
            ->with('cliente')
            ->orderBy('numero')
            ->get()
            ->map(fn (ContaRegistro $registro): Conta => $this->reconstituir($registro))
            ->all());
    }

    public function atividadesRecentes(int $limite): array
    {
        return array_values(MovimentacaoRegistro::query()
            ->join('contas', 'contas.id', '=', 'movimentacoes.conta_id')
            ->orderByDesc('movimentacoes.data_hora')
            ->limit($limite)
            ->get([
                'contas.numero as numero_conta',
                'contas.titular as titular',
                'movimentacoes.tipo as tipo',
                'movimentacoes.valor_centavos as valor_centavos',
                'movimentacoes.data_hora as data_hora',
            ])
            ->map(static fn (MovimentacaoRegistro $registro): AtividadeRecente => new AtividadeRecente(
                (string) $registro->getAttribute('numero_conta'),
                (string) $registro->getAttribute('titular'),
                TipoMovimentacao::from((string) $registro->getAttribute('tipo')),
                Dinheiro::deCentavos((int) $registro->getAttribute('valor_centavos')),
                new DateTimeImmutable((string) $registro->getAttribute('data_hora')),
            ))
            ->all());
    }

    public function extrato(
        string $numero,
        ?string $de,
        ?string $ate,
        ?TipoMovimentacao $tipo,
    ): array {
        $conta = ContaRegistro::query()->where('numero', trim($numero))->first();

        if ($conta === null) {
            throw new OperacaoBancariaException('Conta não encontrada.');
        }

        $consulta = $conta->movimentacoes()->orderByDesc('data_hora');

        if ($de !== null) {
            $consulta->whereDate('data_hora', '>=', $de);
        }

        if ($ate !== null) {
            $consulta->whereDate('data_hora', '<=', $ate);
        }

        if ($tipo !== null) {
            $consulta->where('tipo', $tipo->value);
        }

        return array_values($consulta->get()
            ->map(fn (MovimentacaoRegistro $registro): Movimentacao => new Movimentacao(
                new DateTimeImmutable((string) $registro->getAttribute('data_hora')),
                TipoMovimentacao::from((string) $registro->getAttribute('tipo')),
                Dinheiro::deCentavos((int) $registro->getAttribute('valor_centavos')),
                Dinheiro::deCentavos((int) $registro->getAttribute('saldo_apos_centavos')),
                (string) $registro->getAttribute('descricao'),
            ))
            ->all());
    }

    private function reconstituir(ContaRegistro $registro): Conta
    {
        $saldo = Dinheiro::deCentavos((int) $registro->getAttribute('saldo_centavos'));

        return match ((string) $registro->getAttribute('tipo')) {
            'CORRENTE' => new ContaCorrente(
                (string) $registro->getAttribute('numero'),
                (string) $registro->getAttribute('titular'),
                $saldo,
                Dinheiro::deCentavos((int) $registro->getAttribute('limite_centavos')),
                Dinheiro::deCentavos((int) $registro->getAttribute('taxa_mensal_centavos')),
            ),
            'POUPANCA' => new ContaPoupanca(
                (string) $registro->getAttribute('numero'),
                (string) $registro->getAttribute('titular'),
                $saldo,
                Taxa::deDecimal((string) $registro->getAttribute('taxa_rendimento')),
                (int) $registro->getAttribute('dia_aniversario'),
            ),
            default => throw new OperacaoBancariaException('Tipo de conta armazenado inválido.'),
        };
    }

    /** @param list<Movimentacao> $movimentacoes */
    private function gravarMovimentacoes(ContaRegistro $conta, array $movimentacoes): void
    {
        foreach ($movimentacoes as $movimentacao) {
            $conta->movimentacoes()->create([
                'data_hora' => $movimentacao->dataHora(),
                'tipo' => $movimentacao->tipo()->value,
                'valor_centavos' => $movimentacao->valor()->centavos(),
                'saldo_apos_centavos' => $movimentacao->saldoApos()->centavos(),
                'descricao' => $movimentacao->descricao(),
            ]);
        }
    }
}
