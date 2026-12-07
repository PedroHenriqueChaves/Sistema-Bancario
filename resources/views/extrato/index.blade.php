<?php declare(strict_types=1); ?>
@extends('layouts.app')

@section('title', 'Extrato')
@section('section', 'Extrato')

@section('content')
<div class="page-heading">
    <div><h1>Extrato</h1><p class="page-description">Filtre o histórico por conta, período e tipo de movimentação.</p></div>
</div>
<section class="filter-panel">
    <form method="get" action="{{ route('extrato') }}" class="filter-form">
        <div class="field"><label for="conta">Conta</label><select id="conta" name="conta"><option value="">Selecione uma conta</option>@foreach ($contas as $conta)<option value="{{ $conta->numero() }}" @selected($numeroConta === $conta->numero())>{{ $conta->numero() }} · {{ $conta->titular() }}</option>@endforeach</select></div>
        <div class="field"><label for="de">De</label><input id="de" name="de" type="date" value="{{ $filtros['de'] ?? '' }}"></div>
        <div class="field"><label for="ate">Até</label><input id="ate" name="ate" type="date" value="{{ $filtros['ate'] ?? '' }}">@error('ate')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="tipo">Tipo</label><select id="tipo" name="tipo"><option value="">Todos</option>@foreach ($tipos as $tipo)<option value="{{ $tipo->value }}" @selected(($filtros['tipo'] ?? '') === $tipo->value)>{{ $tipo->rotulo() }}</option>@endforeach</select></div>
        <button class="button button-primary" type="submit">Aplicar filtros</button>
    </form>
</section>
<section class="data-section statement-section">
    <div class="section-heading"><div><h2>{{ $numeroConta !== '' ? 'Conta '.$numeroConta : 'Selecione uma conta' }}</h2></div><span class="count-pill">{{ count($movimentacoes) }} itens</span></div>
    @if ($numeroConta === '')
        <div class="empty-state"><p>Escolha uma conta para consultar suas movimentações.</p></div>
    @elseif (count($movimentacoes) > 0)
        <div class="account-table-wrap"><table class="data-table"><thead><tr><th>Data e hora</th><th>Movimentação</th><th>Descrição</th><th class="align-right">Valor</th><th class="align-right">Saldo após</th></tr></thead><tbody>
        @foreach ($movimentacoes as $movimentacao)
            <tr><td class="muted-cell">{{ $movimentacao->dataHora()->format('d/m/Y H:i') }}</td><td><span class="type-label">{{ $movimentacao->tipo()->rotulo() }}</span></td><td>{{ $movimentacao->descricao() }}</td><td class="align-right amount-cell">{{ $movimentacao->valor()->formatar() }}</td><td class="align-right">{{ $movimentacao->saldoApos()->formatar() }}</td></tr>
        @endforeach
        </tbody></table></div>
    @else
        <div class="empty-state"><p>Nenhuma movimentação corresponde a esses filtros.</p></div>
    @endif
</section>
@endsection
