<?php

declare(strict_types=1);

namespace App\Application\ReadModels;

use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\TipoMovimentacao;
use DateTimeImmutable;

final readonly class AtividadeRecente
{
    public function __construct(
        public string $numeroConta,
        public string $titular,
        public TipoMovimentacao $tipo,
        public Dinheiro $valor,
        public DateTimeImmutable $dataHora,
    ) {}
}
