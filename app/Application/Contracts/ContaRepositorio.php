<?php

declare(strict_types=1);

namespace App\Application\Contracts;

use App\Application\ReadModels\AtividadeRecente;
use App\Domain\Bancario\Conta;
use App\Domain\Bancario\ContaCorrente;
use App\Domain\Bancario\ContaPoupanca;
use App\Domain\Bancario\Movimentacao;
use App\Domain\Bancario\TipoMovimentacao;

interface ContaRepositorio
{
    public function criarCorrente(int $clienteId, ContaCorrente $conta): void;

    public function criarPoupanca(int $clienteId, ContaPoupanca $conta): void;

    public function numeroExiste(string $numero): bool;

    public function buscar(string $numero): ?Conta;

    /** @param list<Movimentacao> $movimentacoes */
    public function salvar(Conta $conta, array $movimentacoes): void;

    /** @return list<Conta> */
    public function listar(): array;

    /** @return list<AtividadeRecente> */
    public function atividadesRecentes(int $limite): array;

    /**
     * @return list<Movimentacao>
     */
    public function extrato(
        string $numero,
        ?string $de,
        ?string $ate,
        ?TipoMovimentacao $tipo,
    ): array;
}
