<?php

declare(strict_types=1);

namespace App\Domain\Bancario;

enum TipoMovimentacao: string
{
    case ABERTURA = 'ABERTURA';
    case DEPOSITO = 'DEPOSITO';
    case SAQUE = 'SAQUE';
    case TRANSFERENCIA_SAIDA = 'TRANSFERENCIA_SAIDA';
    case TRANSFERENCIA_ENTRADA = 'TRANSFERENCIA_ENTRADA';
    case RENDIMENTO = 'RENDIMENTO';

    public function rotulo(): string
    {
        return match ($this) {
            self::ABERTURA => 'Abertura de conta',
            self::DEPOSITO => 'Depósito',
            self::SAQUE => 'Saque',
            self::TRANSFERENCIA_SAIDA => 'Transferência enviada',
            self::TRANSFERENCIA_ENTRADA => 'Transferência recebida',
            self::RENDIMENTO => 'Rendimento de juros',
        };
    }
}
