<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Services\BancoAplicacao;
use App\Domain\Bancario\TipoMovimentacao;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ExtratoController extends Controller
{
    public function __invoke(Request $request, BancoAplicacao $banco): View
    {
        $dados = $request->validate([
            'conta' => ['nullable', 'string', 'max:64'],
            'de' => ['nullable', 'date_format:Y-m-d'],
            'ate' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:de'],
            'tipo' => ['nullable', Rule::enum(TipoMovimentacao::class)],
        ]);
        $numeroConta = trim((string) ($dados['conta'] ?? ''));
        $tipo = isset($dados['tipo']) ? TipoMovimentacao::from($dados['tipo']) : null;

        return view('extrato.index', [
            'contas' => $banco->contas(),
            'numeroConta' => $numeroConta,
            'movimentacoes' => $numeroConta === ''
                ? []
                : $banco->extrato(
                    $numeroConta,
                    $dados['de'] ?? null,
                    $dados['ate'] ?? null,
                    $tipo,
                ),
            'filtros' => $dados,
            'tipos' => TipoMovimentacao::cases(),
        ]);
    }
}
