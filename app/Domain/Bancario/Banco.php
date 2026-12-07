<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

final class Banco
{
    /** @var list<Conta> */
    private array $contas = [];

    /** @var list<Cliente> */
    private array $clientes = [];

    public function adicionarConta(?Conta $conta): void
    {
        if ($conta === null) {
            throw new OperacaoBancariaException('Conta não pode ser nula.');
        }

        if ($this->buscar($conta->numero()) !== null) {
            throw new OperacaoBancariaException(
                'Já existe uma conta com o número '.$conta->numero().'.',
            );
        }

        $this->contas[] = $conta;
    }

    public function adicionarCliente(?Cliente $cliente): void
    {
        if ($cliente === null) {
            throw new OperacaoBancariaException('Cliente não pode ser nulo.');
        }

        $this->clientes[] = $cliente;
    }

    /** @return list<Conta> */
    public function contas(): array
    {
        return $this->contas;
    }

    /** @return list<Cliente> */
    public function clientes(): array
    {
        return $this->clientes;
    }

    public function buscar(?string $numero): ?Conta
    {
        if ($numero === null || trim($numero) === '') {
            return null;
        }

        $chave = trim($numero);

        foreach ($this->contas as $conta) {
            if ($conta->numero() === $chave) {
                return $conta;
            }
        }

        return null;
    }

    public function totalTributos(): Dinheiro
    {
        $total = Dinheiro::zero();

        foreach ($this->contas as $conta) {
            $total = $total->somar($conta->calcularTributo());
        }

        return $total;
    }
}
