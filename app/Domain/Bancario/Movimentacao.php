<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

use DateTimeImmutable;

final readonly class Movimentacao
{
    public function __construct(
        private DateTimeImmutable $dataHora,
        private TipoMovimentacao $tipo,
        private Dinheiro $valor,
        private Dinheiro $saldoApos,
        private string $descricao,
    ) {
    }

    public function dataHora(): DateTimeImmutable
    {
        return $this->dataHora;
    }

    public function tipo(): TipoMovimentacao
    {
        return $this->tipo;
    }

    public function valor(): Dinheiro
    {
        return $this->valor;
    }

    public function saldoApos(): Dinheiro
    {
        return $this->saldoApos;
    }

    public function descricao(): string
    {
        return $this->descricao;
    }
}
