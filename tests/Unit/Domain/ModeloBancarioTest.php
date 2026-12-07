<?php

declare(strict_types=1);

namespace Tests\Unit\Domain;

use App\Domain\Bancario\Banco;
use App\Domain\Bancario\Cliente;
use App\Domain\Bancario\ContaCorrente;
use App\Domain\Bancario\ContaPoupanca;
use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\OperacaoBancariaException;
use App\Domain\Bancario\Taxa;
use App\Domain\Bancario\TipoMovimentacao;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ModeloBancarioTest extends TestCase
{
    private Banco $banco;

    private ContaCorrente $contaCorrente;

    private ContaPoupanca $contaPoupanca;

    protected function setUp(): void
    {
        parent::setUp();

        $this->banco = new Banco;
        $this->contaCorrente = new ContaCorrente(
            '001-1',
            'Ana Silva',
            Dinheiro::deDecimal('1500.00'),
            Dinheiro::deDecimal('500.00'),
            Dinheiro::deDecimal('12.50'),
        );
        $this->contaPoupanca = new ContaPoupanca(
            '002-2',
            'Carlos Lima',
            Dinheiro::deDecimal('8000.00'),
            Taxa::deDecimal('0.005'),
            10,
        );
        $this->banco->adicionarConta($this->contaCorrente);
        $this->banco->adicionarConta($this->contaPoupanca);
    }

    #[Test]
    public function deveDepositarValorPositivoComPrecisaoExata(): void
    {
        $novoSaldo = $this->contaCorrente->depositar(Dinheiro::deDecimal('250.35'));

        self::assertSame(175035, $novoSaldo->centavos());
        self::assertSame(175035, $this->contaCorrente->saldo()->centavos());
    }

    #[Test]
    public function naoDeveDepositarValorZero(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $this->contaCorrente->depositar(Dinheiro::zero());
    }

    #[Test]
    public function naoDeveDepositarValorNegativo(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $this->contaCorrente->depositar(Dinheiro::deDecimal('-50.00'));
    }

    #[Test]
    public function naoDeveDepositarAbaixoDeUmCentavo(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $this->contaCorrente->depositar(Dinheiro::deDecimal('0.001'));
    }

    #[Test]
    public function deveSacarDentroDoSaldo(): void
    {
        $novoSaldo = $this->contaCorrente->sacar(Dinheiro::deDecimal('500.00'));

        self::assertSame(100000, $novoSaldo->centavos());
        self::assertSame(100000, $this->contaCorrente->saldo()->centavos());
    }

    #[Test]
    public function naoDeveSacarAcimaDoSaldoMesmoComLimiteDefinido(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $this->contaCorrente->sacar(Dinheiro::deDecimal('1600.00'));
    }

    #[Test]
    public function devePreservarSaldoQuandoSaqueFalha(): void
    {
        try {
            $this->contaCorrente->sacar(Dinheiro::deDecimal('1600.00'));
            self::fail('O saque deveria ter sido rejeitado.');
        } catch (OperacaoBancariaException $esperado) {
            self::assertSame('Saldo insuficiente.', $esperado->getMessage());
        }

        self::assertSame(150000, $this->contaCorrente->saldo()->centavos());
    }

    #[Test]
    public function naoDeveSacarValorZeroOuNegativo(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $this->contaPoupanca->sacar(Dinheiro::deDecimal('-10.00'));
    }

    #[Test]
    public function deveAplicarJurosNaContaPoupanca(): void
    {
        $juros = $this->contaPoupanca->renderJuros();

        self::assertSame(4000, $juros->centavos());
        self::assertSame(804000, $this->contaPoupanca->saldo()->centavos());
    }

    #[Test]
    public function deveRetornarZeroAoRenderJurosComSaldoZerado(): void
    {
        $zerada = new ContaPoupanca(
            '003-3',
            'Maria Souza',
            Dinheiro::zero(),
            Taxa::deDecimal('0.005'),
            15,
        );

        $juros = $zerada->renderJuros();

        self::assertSame(0, $juros->centavos());
        self::assertSame(0, $zerada->saldo()->centavos());
    }

    #[Test]
    public function deveCalcularTributosPorPolimorfismo(): void
    {
        self::assertSame(1250, $this->contaCorrente->calcularTributo()->centavos());
        self::assertSame(15, $this->contaPoupanca->calcularTributo()->centavos());
        self::assertSame(1265, $this->banco->totalTributos()->centavos());
    }

    #[Test]
    public function deveBuscarContaExistenteERetornarNullParaInexistente(): void
    {
        self::assertSame($this->contaCorrente, $this->banco->buscar('001-1'));
        self::assertSame($this->contaPoupanca, $this->banco->buscar('002-2'));
        self::assertNull($this->banco->buscar('999-9'));
        self::assertNull($this->banco->buscar('   '));
        self::assertNull($this->banco->buscar(null));
    }

    #[Test]
    public function naoDevePermitirContaComNumeroDuplicado(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        $duplicada = new ContaCorrente(
            '001-1',
            'Outro Titular',
            Dinheiro::deDecimal('10.00'),
            Dinheiro::zero(),
            Dinheiro::zero(),
        );
        $this->banco->adicionarConta($duplicada);
    }

    #[Test]
    public function naoDevePermitirDiaAniversarioInvalido(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        new ContaPoupanca(
            '004-4',
            'Joao',
            Dinheiro::deDecimal('10.00'),
            Taxa::deDecimal('0.005'),
            29,
        );
    }

    #[Test]
    public function naoDevePermitirCpfInvalido(): void
    {
        $this->expectException(OperacaoBancariaException::class);

        new Cliente('Joao', '123.456');
    }

    #[Test]
    public function deveVincularContasAoClienteSemDuplicar(): void
    {
        $cliente = new Cliente('Ana Silva', '123.456.789-00');
        $cliente->adicionarConta($this->contaCorrente);
        $cliente->adicionarConta($this->contaCorrente);
        $this->banco->adicionarCliente($cliente);

        self::assertCount(1, $cliente->contas());
        self::assertSame($this->contaCorrente, $cliente->contas()[0]);
    }

    #[Test]
    public function deveRetornarListaDeContasImutavel(): void
    {
        $contas = $this->banco->contas();
        array_pop($contas);

        self::assertCount(1, $contas);
        self::assertCount(2, $this->banco->contas());
    }

    #[Test]
    public function deveTransferirERegistrarMovimentacoesNosDoisLados(): void
    {
        $destino = new ContaCorrente(
            '003-3',
            'Maria Souza',
            Dinheiro::deDecimal('100.00'),
            Dinheiro::zero(),
            Dinheiro::zero(),
        );

        $this->contaCorrente->transferirPara($destino, Dinheiro::deDecimal('25.50'));

        self::assertSame(147450, $this->contaCorrente->saldo()->centavos());
        self::assertSame(12550, $destino->saldo()->centavos());
        self::assertSame(
            TipoMovimentacao::TRANSFERENCIA_SAIDA,
            $this->contaCorrente->movimentacoes()[1]->tipo(),
        );
        self::assertSame(
            TipoMovimentacao::TRANSFERENCIA_ENTRADA,
            $destino->movimentacoes()[1]->tipo(),
        );
    }

    #[Test]
    public function arredondaValoresMonetariosComHalfUpEFormataEmReais(): void
    {
        $valor = Dinheiro::deDecimal('1.005');

        self::assertSame(101, $valor->centavos());
        self::assertSame('R$ 1.234,56', Dinheiro::deDecimal('1234.56')->formatar());
    }
}
