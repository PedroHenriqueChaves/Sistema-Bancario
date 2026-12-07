<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

final class ContaPoupanca extends Conta
{
    private const IOF = '0.0038';

    private readonly Taxa $taxaRendimento;

    private readonly int $diaAniversario;

    public function __construct(
        string $numero,
        string $titular,
        ?Dinheiro $saldoInicial,
        ?Taxa $taxaRendimento,
        int $diaAniversario,
    ) {
        parent::__construct($numero, $titular, $saldoInicial);
        $this->taxaRendimento = Validacoes::exigirTaxaNaoNegativa(
            $taxaRendimento,
            'Taxa de rendimento',
        );

        if ($diaAniversario < 1 || $diaAniversario > 28) {
            throw new OperacaoBancariaException('Dia de aniversário deve estar entre 1 e 28.');
        }

        $this->diaAniversario = $diaAniversario;
    }

    public function renderJuros(): Dinheiro
    {
        $juros = $this->saldo->multiplicarPor($this->taxaRendimento);

        if ($juros->comparar(Dinheiro::zero()) > 0) {
            $this->creditarInterno(
                $juros,
                TipoMovimentacao::RENDIMENTO,
                'Rendimento mensal aplicado',
            );
        }

        return $juros;
    }

    public function taxaRendimento(): Taxa
    {
        return $this->taxaRendimento;
    }

    public function diaAniversario(): int
    {
        return $this->diaAniversario;
    }

    public function calcularTributo(): Dinheiro
    {
        $taxaIof = Taxa::deDecimal(self::IOF, 'IOF');

        return $this->saldo->multiplicarPor($this->taxaRendimento->multiplicar($taxaIof));
    }

    public function tipo(): string
    {
        return 'Poupança';
    }
}
