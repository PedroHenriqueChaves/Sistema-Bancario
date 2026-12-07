<?php

declare(strict_types=1);

namespace App\Application\ReadModels;

use App\Domain\Bancario\Conta;
use App\Domain\Bancario\Dinheiro;

final readonly class VisaoGeral
{
    /**
     * @param  list<Conta>  $contas
     * @param  list<AtividadeRecente>  $atividades
     */
    public function __construct(
        public Dinheiro $saldoTotal,
        public Dinheiro $tributosMensais,
        public array $contas,
        public array $atividades,
    ) {}
}
