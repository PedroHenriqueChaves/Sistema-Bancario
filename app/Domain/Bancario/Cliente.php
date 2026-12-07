<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

final class Cliente
{
    /** @var list<Conta> */
    private array $contas = [];

    private readonly string $nome;

    private readonly string $cpf;

    public function __construct(
        string $nome,
        string $cpf,
    ) {
        $this->nome = Validacoes::exigirTextoObrigatorio($nome, 'Nome do cliente');
        $this->cpf = self::validarCpf($cpf);
    }

    private static function validarCpf(string $cpf): string
    {
        $normalizado = Validacoes::exigirTextoObrigatorio($cpf, 'CPF');
        $digitos = preg_replace('/\D/', '', $normalizado);

        if ($digitos === null || strlen($digitos) !== 11) {
            throw new OperacaoBancariaException('CPF deve conter 11 dígitos.');
        }

        return $normalizado;
    }

    public function adicionarConta(?Conta $conta): void
    {
        if ($conta === null) {
            throw new OperacaoBancariaException('Conta não pode ser nula.');
        }

        if (! in_array($conta, $this->contas, true)) {
            $this->contas[] = $conta;
        }
    }

    /** @return list<Conta> */
    public function contas(): array
    {
        return $this->contas;
    }

    public function nome(): string
    {
        return $this->nome;
    }

    public function cpf(): string
    {
        return $this->cpf;
    }
}
