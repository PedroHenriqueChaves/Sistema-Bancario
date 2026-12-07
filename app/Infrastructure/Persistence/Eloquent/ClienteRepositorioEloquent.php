<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use App\Application\Contracts\ClienteRepositorio;
use App\Domain\Bancario\Cliente;

final class ClienteRepositorioEloquent implements ClienteRepositorio
{
    public function criar(Cliente $cliente): int
    {
        $registro = ClienteRegistro::query()->create([
            'nome' => $cliente->nome(),
            'cpf' => $cliente->cpf(),
        ]);

        return (int) $registro->getKey();
    }

    public function existe(int $id): bool
    {
        return ClienteRegistro::query()->whereKey($id)->exists();
    }

    public function listar(): array
    {
        return array_values(ClienteRegistro::query()
            ->orderBy('nome')
            ->get(['id', 'nome', 'cpf'])
            ->map(static fn (ClienteRegistro $cliente): array => [
                'id' => (int) $cliente->getKey(),
                'nome' => (string) $cliente->getAttribute('nome'),
                'cpf' => (string) $cliente->getAttribute('cpf'),
            ])
            ->all());
    }
}
