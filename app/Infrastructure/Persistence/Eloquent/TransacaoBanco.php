<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Application\Contracts\Transacao;
use Closure;
use Illuminate\Support\Facades\DB;

final class TransacaoBanco implements Transacao
{
    public function executar(callable $operacao): mixed
    {
        return DB::transaction(Closure::fromCallable($operacao));
    }
}
