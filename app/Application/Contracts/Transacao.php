<?php

declare(strict_types=1);

namespace App\Application\Contracts;

interface Transacao
{
    public function executar(callable $operacao): mixed;
}
