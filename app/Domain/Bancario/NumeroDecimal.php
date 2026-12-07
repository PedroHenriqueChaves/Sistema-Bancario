<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\NumberFormatException;

final class NumeroDecimal
{
    private function __construct()
    {
    }

    public static function parse(string $texto, string $nomeCampo): BigDecimal
    {
        if (trim($texto) === '') {
            throw new OperacaoBancariaException($nomeCampo.' é obrigatório.');
        }

        $valor = str_replace(['R$', ' '], '', trim($texto));
        $ultimaVirgula = strrpos($valor, ',');
        $ultimoPonto = strrpos($valor, '.');

        if ($ultimaVirgula !== false && $ultimoPonto !== false) {
            if ($ultimaVirgula > $ultimoPonto) {
                $valor = str_replace('.', '', $valor);
                $valor = str_replace(',', '.', $valor);
            } else {
                $valor = str_replace(',', '', $valor);
            }
        } elseif ($ultimaVirgula !== false) {
            $valor = str_replace(',', '.', $valor);
        }

        try {
            return BigDecimal::of($valor);
        } catch (NumberFormatException) {
            throw new OperacaoBancariaException($nomeCampo.' inválido.');
        }
    }
}
