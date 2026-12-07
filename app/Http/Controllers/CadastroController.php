<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Services\BancoAplicacao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class CadastroController extends Controller
{
    public function index(BancoAplicacao $banco): View
    {
        return view('cadastros.index', [
            'clientes' => $banco->clientes(),
        ]);
    }

    public function criarCliente(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'max:20'],
        ]);

        $banco->criarCliente($dados['nome'], $dados['cpf']);

        return to_route('cadastros')->with('sucesso', 'Cliente cadastrado.');
    }

    public function criarContaCorrente(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'cliente_id' => ['required', 'integer', 'min:1'],
            'numero' => ['required', 'string', 'max:64'],
            'titular' => ['required', 'string', 'max:120'],
            'saldo_inicial' => ['required', 'string', 'max:32'],
            'limite' => ['required', 'string', 'max:32'],
            'taxa_mensal' => ['required', 'string', 'max:32'],
        ]);

        $banco->criarContaCorrente(
            (int) $dados['cliente_id'],
            $dados['numero'],
            $dados['titular'],
            $dados['saldo_inicial'],
            $dados['limite'],
            $dados['taxa_mensal'],
        );

        return to_route('cadastros')->with('sucesso', 'Conta corrente cadastrada.');
    }

    public function criarContaPoupanca(Request $request, BancoAplicacao $banco): RedirectResponse
    {
        $dados = $request->validate([
            'cliente_id' => ['required', 'integer', 'min:1'],
            'numero' => ['required', 'string', 'max:64'],
            'titular' => ['required', 'string', 'max:120'],
            'saldo_inicial' => ['required', 'string', 'max:32'],
            'taxa_rendimento' => ['required', 'string', 'max:32'],
            'dia_aniversario' => ['required', 'integer', 'between:1,28'],
        ]);

        $banco->criarContaPoupanca(
            (int) $dados['cliente_id'],
            $dados['numero'],
            $dados['titular'],
            $dados['saldo_inicial'],
            $dados['taxa_rendimento'],
            (int) $dados['dia_aniversario'],
        );

        return to_route('cadastros')->with('sucesso', 'Conta poupança cadastrada.');
    }
}
