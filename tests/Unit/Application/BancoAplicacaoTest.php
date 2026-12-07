<?php

declare(strict_types=1);

namespace Tests\Unit\Application;

use App\Application\Contracts\ClienteRepositorio;
use App\Application\Contracts\ContaRepositorio;
use App\Application\Contracts\Transacao;
use App\Application\Services\BancoAplicacao;
use App\Domain\Bancario\Conta;
use App\Domain\Bancario\ContaCorrente;
use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\TipoMovimentacao;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BancoAplicacaoTest extends TestCase
{
    #[Test]
    public function depositarCoordenaDominioEPersistenciaDentroDaTransacao(): void
    {
        $conta = new ContaCorrente(
            '001-1',
            'Ana Silva',
            Dinheiro::deDecimal('1500.00'),
            Dinheiro::zero(),
            Dinheiro::zero(),
        );
        $clientes = $this->createStub(ClienteRepositorio::class);
        $contas = $this->createMock(ContaRepositorio::class);
        $transacao = $this->createMock(Transacao::class);

        $contas->expects(self::once())
            ->method('buscar')
            ->with('001-1')
            ->willReturn($conta);
        $contas->expects(self::once())
            ->method('salvar')
            ->with(
                self::identicalTo($conta),
                self::callback(static function (array $movimentacoes): bool {
                    return count($movimentacoes) === 1
                        && $movimentacoes[0]->tipo() === TipoMovimentacao::DEPOSITO
                        && $movimentacoes[0]->saldoApos()->centavos() === 175035;
                }),
            );
        $transacao->expects(self::once())
            ->method('executar')
            ->willReturnCallback(static fn (callable $operacao): mixed => $operacao());

        $aplicacao = new BancoAplicacao($clientes, $contas, $transacao);

        $resultado = $aplicacao->depositar('001-1', '250.35');

        self::assertSame(175035, $resultado->centavos());
    }

    #[Test]
    public function transferirPersisteAmbosOsLadosNaMesmaTransacao(): void
    {
        $origem = new ContaCorrente(
            '001-1',
            'Ana Silva',
            Dinheiro::deDecimal('1500.00'),
            Dinheiro::zero(),
            Dinheiro::zero(),
        );
        $destino = new ContaCorrente(
            '002-2',
            'Carlos Lima',
            Dinheiro::zero(),
            Dinheiro::zero(),
            Dinheiro::zero(),
        );
        $clientes = $this->createStub(ClienteRepositorio::class);
        $contas = $this->createMock(ContaRepositorio::class);
        $transacao = $this->createMock(Transacao::class);

        $contas->expects(self::exactly(2))
            ->method('buscar')
            ->willReturnMap([
                ['001-1', $origem],
                ['002-2', $destino],
            ]);
        $salvos = [];
        $contas->expects(self::exactly(2))
            ->method('salvar')
            ->willReturnCallback(static function (Conta $conta, array $movimentacoes) use (&$salvos): void {
                $salvos[$conta->numero()] = $movimentacoes;
            });
        $transacao->expects(self::once())
            ->method('executar')
            ->willReturnCallback(static fn (callable $operacao): mixed => $operacao());

        $aplicacao = new BancoAplicacao($clientes, $contas, $transacao);
        $aplicacao->transferir('001-1', '002-2', '250.00');

        self::assertSame(125000, $origem->saldo()->centavos());
        self::assertSame(25000, $destino->saldo()->centavos());
        self::assertSame(
            TipoMovimentacao::TRANSFERENCIA_SAIDA,
            $salvos['001-1'][0]->tipo(),
        );
        self::assertSame(
            TipoMovimentacao::TRANSFERENCIA_ENTRADA,
            $salvos['002-2'][0]->tipo(),
        );
    }
}
