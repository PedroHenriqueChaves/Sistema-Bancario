<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

use DateTimeImmutable;

abstract class Conta implements Tributavel
{
    /** @var list<Movimentacao> */
    private array $movimentacoes = [];

    protected readonly string $numero;

    protected readonly string $titular;

    protected Dinheiro $saldo;

    protected function __construct(string $numero, string $titular, ?Dinheiro $saldoInicial)
    {
        $this->numero = Validacoes::exigirTextoObrigatorio($numero, 'Número da conta');
        $this->titular = Validacoes::exigirTextoObrigatorio($titular, 'Titular');
        $this->saldo = Validacoes::exigirValorNaoNegativo($saldoInicial, 'Saldo inicial');

        if ($this->saldo->comparar(Dinheiro::zero()) > 0) {
            $this->registrarMovimentacao(TipoMovimentacao::ABERTURA, $this->saldo, 'Saldo inicial');
        }
    }

    public function numero(): string
    {
        return $this->numero;
    }

    public function titular(): string
    {
        return $this->titular;
    }

    public function saldo(): Dinheiro
    {
        return $this->saldo;
    }

    /** @return list<Movimentacao> */
    public function movimentacoes(): array
    {
        return $this->movimentacoes;
    }

    public function depositar(?Dinheiro $valor): Dinheiro
    {
        return $this->creditarInterno(
            Validacoes::exigirValorPositivo($valor, 'Valor'),
            TipoMovimentacao::DEPOSITO,
            'Depósito em conta',
        );
    }

    public function sacar(?Dinheiro $valor): Dinheiro
    {
        return $this->debitarInterno(
            Validacoes::exigirValorPositivo($valor, 'Valor'),
            TipoMovimentacao::SAQUE,
            'Saque em conta',
        );
    }

    public function transferirPara(?Conta $destino, ?Dinheiro $valor): void
    {
        if ($destino === null) {
            throw new OperacaoBancariaException('Conta de destino é obrigatória.');
        }

        if ($this->numero === $destino->numero()) {
            throw new OperacaoBancariaException('Conta de origem e destino devem ser diferentes.');
        }

        $valorNormalizado = Validacoes::exigirValorPositivo($valor, 'Valor da transferência');

        if ($valorNormalizado->comparar($this->saldo) > 0) {
            throw new OperacaoBancariaException('Saldo insuficiente para transferência.');
        }

        $destino->saldo()->somar($valorNormalizado);

        $this->debitarInterno(
            $valorNormalizado,
            TipoMovimentacao::TRANSFERENCIA_SAIDA,
            'Para conta '.$destino->numero(),
        );
        $destino->creditarInterno(
            $valorNormalizado,
            TipoMovimentacao::TRANSFERENCIA_ENTRADA,
            'Da conta '.$this->numero,
        );
    }

    abstract public function tipo(): string;

    protected function creditarInterno(
        Dinheiro $valor,
        TipoMovimentacao $tipo,
        string $descricao,
    ): Dinheiro {
        $this->saldo = $this->saldo->somar($valor);
        $this->registrarMovimentacao($tipo, $valor, $descricao);

        return $this->saldo;
    }

    protected function debitarInterno(
        Dinheiro $valor,
        TipoMovimentacao $tipo,
        string $descricao,
    ): Dinheiro {
        if ($valor->comparar($this->saldo) > 0) {
            throw new OperacaoBancariaException('Saldo insuficiente.');
        }

        $this->saldo = $this->saldo->subtrair($valor);
        $this->registrarMovimentacao($tipo, $valor, $descricao);

        return $this->saldo;
    }

    private function registrarMovimentacao(
        TipoMovimentacao $tipo,
        Dinheiro $valor,
        string $descricao,
    ): void {
        $this->movimentacoes[] = new Movimentacao(
            new DateTimeImmutable(),
            $tipo,
            $valor,
            $this->saldo,
            $descricao,
        );
    }
}
