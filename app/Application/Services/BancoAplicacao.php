<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Contracts\ClienteRepositorio;
use App\Application\Contracts\ContaRepositorio;
use App\Application\Contracts\Transacao;
use App\Application\ReadModels\VisaoGeral;
use App\Domain\Bancario\Cliente;
use App\Domain\Bancario\Conta;
use App\Domain\Bancario\ContaCorrente;
use App\Domain\Bancario\ContaPoupanca;
use App\Domain\Bancario\Dinheiro;
use App\Domain\Bancario\Movimentacao;
use App\Domain\Bancario\OperacaoBancariaException;
use App\Domain\Bancario\Taxa;
use App\Domain\Bancario\TipoMovimentacao;

final readonly class BancoAplicacao
{
    public function __construct(
        private ClienteRepositorio $clientes,
        private ContaRepositorio $contas,
        private Transacao $transacao,
    ) {}

    public function criarCliente(string $nome, string $cpf): int
    {
        return $this->clientes->criar(new Cliente($nome, $cpf));
    }

    public function criarContaCorrente(
        int $clienteId,
        string $numero,
        string $titular,
        string $saldoInicial,
        string $limite,
        string $taxaMensal,
    ): void {
        $this->transacao->executar(function () use (
            $clienteId,
            $numero,
            $titular,
            $saldoInicial,
            $limite,
            $taxaMensal,
        ): void {
            $this->exigirCliente($clienteId);
            $this->exigirNumeroDisponivel($numero);
            $conta = new ContaCorrente(
                $numero,
                $titular,
                Dinheiro::deDecimal($saldoInicial, 'Saldo inicial'),
                Dinheiro::deDecimal($limite, 'Limite'),
                Dinheiro::deDecimal($taxaMensal, 'Taxa mensal'),
            );
            $this->contas->criarCorrente($clienteId, $conta);
        });
    }

    public function criarContaPoupanca(
        int $clienteId,
        string $numero,
        string $titular,
        string $saldoInicial,
        string $taxaRendimento,
        int $diaAniversario,
    ): void {
        $this->transacao->executar(function () use (
            $clienteId,
            $numero,
            $titular,
            $saldoInicial,
            $taxaRendimento,
            $diaAniversario,
        ): void {
            $this->exigirCliente($clienteId);
            $this->exigirNumeroDisponivel($numero);
            $conta = new ContaPoupanca(
                $numero,
                $titular,
                Dinheiro::deDecimal($saldoInicial, 'Saldo inicial'),
                Taxa::deDecimal($taxaRendimento, 'Taxa de rendimento'),
                $diaAniversario,
            );
            $this->contas->criarPoupanca($clienteId, $conta);
        });
    }

    public function depositar(string $numero, string $valor): Dinheiro
    {
        return $this->alterarConta(
            $numero,
            static fn (Conta $conta): Dinheiro => $conta->depositar(
                Dinheiro::deDecimal($valor),
            ),
        );
    }

    public function sacar(string $numero, string $valor): Dinheiro
    {
        return $this->alterarConta(
            $numero,
            static fn (Conta $conta): Dinheiro => $conta->sacar(
                Dinheiro::deDecimal($valor),
            ),
        );
    }

    public function transferir(string $origem, string $destino, string $valor): void
    {
        $this->transacao->executar(function () use ($origem, $destino, $valor): void {
            $contaOrigem = $this->exigirConta($origem);
            $contaDestino = $this->exigirConta($destino);
            $movimentacoesOrigemAntes = count($contaOrigem->movimentacoes());
            $movimentacoesDestinoAntes = count($contaDestino->movimentacoes());

            $contaOrigem->transferirPara($contaDestino, Dinheiro::deDecimal($valor));

            $this->contas->salvar(
                $contaOrigem,
                array_slice($contaOrigem->movimentacoes(), $movimentacoesOrigemAntes),
            );
            $this->contas->salvar(
                $contaDestino,
                array_slice($contaDestino->movimentacoes(), $movimentacoesDestinoAntes),
            );
        });
    }

    public function aplicarRendimento(string $numero): Dinheiro
    {
        return $this->alterarConta($numero, static function (Conta $conta): Dinheiro {
            if (! $conta instanceof ContaPoupanca) {
                throw new OperacaoBancariaException('Conta não encontrada ou não é poupança.');
            }

            return $conta->renderJuros();
        });
    }

    /** @return list<Conta> */
    public function contas(): array
    {
        return $this->contas->listar();
    }

    /** @return list<array{id: int, nome: string, cpf: string}> */
    public function clientes(): array
    {
        return $this->clientes->listar();
    }

    public function visaoGeral(): VisaoGeral
    {
        $contas = $this->contas->listar();
        $saldoTotal = Dinheiro::zero();
        $tributosMensais = Dinheiro::zero();

        foreach ($contas as $conta) {
            $saldoTotal = $saldoTotal->somar($conta->saldo());
            $tributosMensais = $tributosMensais->somar($conta->calcularTributo());
        }

        return new VisaoGeral(
            $saldoTotal,
            $tributosMensais,
            $contas,
            $this->contas->atividadesRecentes(8),
        );
    }

    /**
     * @return list<Movimentacao>
     */
    public function extrato(
        string $numero,
        ?string $de = null,
        ?string $ate = null,
        ?TipoMovimentacao $tipo = null,
    ): array {
        $this->exigirConta($numero);

        return $this->contas->extrato($numero, $de, $ate, $tipo);
    }

    /** @param callable(Conta): Dinheiro $operacao */
    private function alterarConta(string $numero, callable $operacao): Dinheiro
    {
        return $this->transacao->executar(function () use ($numero, $operacao): Dinheiro {
            $conta = $this->exigirConta($numero);
            $movimentacoesAntes = count($conta->movimentacoes());
            $saldo = $operacao($conta);
            $novasMovimentacoes = array_slice(
                $conta->movimentacoes(),
                $movimentacoesAntes,
            );
            $this->contas->salvar($conta, $novasMovimentacoes);

            return $saldo;
        });
    }

    private function exigirCliente(int $clienteId): void
    {
        if (! $this->clientes->existe($clienteId)) {
            throw new OperacaoBancariaException('Cliente não encontrado.');
        }
    }

    private function exigirNumeroDisponivel(string $numero): void
    {
        if ($this->contas->numeroExiste($numero)) {
            throw new OperacaoBancariaException('Número de conta já cadastrado.');
        }
    }

    private function exigirConta(string $numero): Conta
    {
        $conta = $this->contas->buscar($numero);

        if ($conta === null) {
            throw new OperacaoBancariaException('Conta não encontrada.');
        }

        return $conta;
    }
}
