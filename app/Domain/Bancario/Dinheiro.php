<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

use Brick\Math\BigDecimal;
use Brick\Math\BigInteger;
use Brick\Math\Exception\IntegerOverflowException;
use Brick\Math\RoundingMode;

final readonly class Dinheiro
{
    private function __construct(private int $centavos)
    {
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public static function deCentavos(int $centavos): self
    {
        return new self($centavos);
    }

    public static function deDecimal(string $valor, string $nomeCampo = 'Valor'): self
    {
        $valorEmCentavos = NumeroDecimal::parse($valor, $nomeCampo)
            ->multipliedBy(100)
            ->toScale(0, RoundingMode::HalfUp);

        try {
            return new self($valorEmCentavos->toInt());
        } catch (IntegerOverflowException) {
            throw new OperacaoBancariaException($nomeCampo.' excede o limite suportado.');
        }
    }

    public function centavos(): int
    {
        return $this->centavos;
    }

    public function somar(self $outro): self
    {
        try {
            return new self(BigInteger::of($this->centavos)->plus($outro->centavos)->toInt());
        } catch (IntegerOverflowException) {
            throw new OperacaoBancariaException('O saldo excede o limite suportado.');
        }
    }

    public function subtrair(self $outro): self
    {
        try {
            return new self(BigInteger::of($this->centavos)->minus($outro->centavos)->toInt());
        } catch (IntegerOverflowException) {
            throw new OperacaoBancariaException('O saldo excede o limite suportado.');
        }
    }

    public function multiplicarPor(Taxa $taxa): self
    {
        try {
            $resultado = BigDecimal::of($this->centavos)
                ->multipliedBy($taxa->valor())
                ->toScale(0, RoundingMode::HalfUp)
                ->toInt();

            return new self($resultado);
        } catch (IntegerOverflowException) {
            throw new OperacaoBancariaException('O valor calculado excede o limite suportado.');
        }
    }

    public function comparar(self $outro): int
    {
        return $this->centavos <=> $outro->centavos;
    }

    public function formatar(): string
    {
        $valor = (string) $this->centavos;
        $negativo = str_starts_with($valor, '-');
        $digitos = $negativo ? substr($valor, 1) : $valor;
        $digitos = str_pad($digitos, 3, '0', STR_PAD_LEFT);
        $inteiros = substr($digitos, 0, -2);
        $centavos = substr($digitos, -2);
        $inteiros = preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $inteiros) ?? $inteiros;

        return 'R$ '.($negativo ? '-' : '').$inteiros.','.$centavos;
    }
}
