<?php

declare(strict_types=1);

namespace App\Application\Contracts;

use App\Domain\Bancario\Cliente;

interface ClienteRepositorio
{
    public function criar(Cliente $cliente): int;

    public function existe(int $id): bool;

    /** @return list<array{id: int, nome: string, cpf: string}> */
    public function listar(): array;
}
