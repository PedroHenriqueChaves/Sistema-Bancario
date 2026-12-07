<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

final class ContaCorrente extends Conta
{
    private readonly Dinheiro $limite;

    private readonly Dinheiro $taxaMensal;

    public function __construct(
        string $numero,
        string $titular,
        ?Dinheiro $saldoInicial,
        ?Dinheiro $limite,
        ?Dinheiro $taxaMensal,
    ) {
        parent::__construct($numero, $titular, $saldoInicial);
        $this->limite = Validacoes::exigirValorNaoNegativo($limite, 'Limite');
        $this->taxaMensal = Validacoes::exigirValorNaoNegativo($taxaMensal, 'Taxa mensal');
    }

    public function limite(): Dinheiro
    {
        return $this->limite;
    }

    public function taxaMensal(): Dinheiro
    {
        return $this->taxaMensal;
    }

    public function calcularTributo(): Dinheiro
    {
        return $this->taxaMensal;
    }

    public function tipo(): string
    {
        return 'Corrente';
    }
}
