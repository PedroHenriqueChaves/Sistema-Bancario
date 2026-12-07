<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

use Brick\Math\BigDecimal;

final readonly class Taxa
{
    private function __construct(private BigDecimal $valor)
    {
    }

    public static function deDecimal(string $valor, string $nomeCampo = 'Taxa'): self
    {
        $taxa = NumeroDecimal::parse($valor, $nomeCampo);

        if ($taxa->compareTo(BigDecimal::zero()) < 0) {
            throw new OperacaoBancariaException($nomeCampo.' não pode ser negativa.');
        }

        return new self($taxa);
    }

    public function valor(): BigDecimal
    {
        return $this->valor;
    }

    public function multiplicar(self $outra): self
    {
        return new self($this->valor->multipliedBy($outra->valor));
    }
}
