<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

final class Validacoes
{
    private function __construct()
    {
    }

    public static function exigirTextoObrigatorio(?string $valor, string $nomeCampo): string
    {
        if ($valor === null || trim($valor) === '') {
            throw new OperacaoBancariaException($nomeCampo.' é obrigatório.');
        }

        return trim($valor);
    }

    public static function exigirValorNaoNegativo(?Dinheiro $valor, string $nomeCampo): Dinheiro
    {
        if ($valor === null) {
            throw new OperacaoBancariaException($nomeCampo.' é obrigatório.');
        }

        if ($valor->comparar(Dinheiro::zero()) < 0) {
            throw new OperacaoBancariaException($nomeCampo.' não pode ser negativo.');
        }

        return $valor;
    }

    public static function exigirValorPositivo(?Dinheiro $valor, string $nomeCampo): Dinheiro
    {
        if ($valor === null) {
            throw new OperacaoBancariaException($nomeCampo.' é obrigatório.');
        }

        if ($valor->comparar(Dinheiro::zero()) <= 0) {
            throw new OperacaoBancariaException($nomeCampo.' deve ser maior que zero.');
        }

        return $valor;
    }

    public static function exigirTaxaNaoNegativa(?Taxa $taxa, string $nomeCampo): Taxa
    {
        if ($taxa === null) {
            throw new OperacaoBancariaException($nomeCampo.' é obrigatória.');
        }

        return $taxa;
    }
}
