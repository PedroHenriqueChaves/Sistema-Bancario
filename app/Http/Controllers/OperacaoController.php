<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Services\BancoAplicacao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class OperacaoController extends Controller
{
    public function deposito(BancoAplicacao $banco): View
    {
        return view('operacoes.formulario', [
            'titulo' => 'Fazer depósito',
            'descricao' => 'Adicione um valor positivo a uma conta.',
            'action' => route('operacoes.deposito'),
            'contas' => $banco->contas(),
            'operacao' => 'deposito',
        ]);
    }

    public function saque(BancoAplicacao $banco): View
    {
        return view('operacoes.formulario', [
            'titulo' => 'Fazer saque',
            'descricao' => 'O saque precisa caber no saldo disponível da conta.',
            'action' => route('operacoes.saque'),
            'contas' => $banco->contas(),
            'operacao' => 'saque',
        ]);
    }

    public function transferencia(BancoAplicacao $banco): View
    {
        return view('operacoes.formulario', [
            'titulo' => 'Transferir entre contas',
            'descricao' => 'A transferência é validada e confirmada como uma única operação.',
            'action' => route('operacoes.transferencia'),
            'contas' => $banco->contas(),
            'operacao' => 'transferencia',
        ]);
    }

    public function depositar(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'conta' => ['required', 'string', 'max:64'],
            'valor' => ['required', 'string', 'max:32'],
        ]);

        $saldo = $banco->depositar($dados['conta'], $dados['valor']);

        return to_route('painel')->with('sucesso', 'Depósito realizado. Novo saldo: '.$saldo->formatar());
    }

    public function sacar(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'conta' => ['required', 'string', 'max:64'],
            'valor' => ['required', 'string', 'max:32'],
        ]);

        $saldo = $banco->sacar($dados['conta'], $dados['valor']);

        return to_route('painel')->with('sucesso', 'Saque realizado. Novo saldo: '.$saldo->formatar());
    }

    public function transferir(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'origem' => ['required', 'string', 'max:64'],
            'destino' => ['required', 'string', 'different:origem', 'max:64'],
            'valor' => ['required', 'string', 'max:32'],
        ]);

        $banco->transferir($dados['origem'], $dados['destino'], $dados['valor']);

        return to_route('painel')->with('sucesso', 'Transferência concluída.');
    }

    public function aplicarRendimento(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'conta' => ['required', 'string', 'max:64'],
        ]);

        $juros = $banco->aplicarRendimento($dados['conta']);

        return to_route('painel')->with('sucesso', 'Rendimento de '.$juros->formatar().' aplicado.');
    }
}
