<?php declare(strict_types=1); ?>
@extends('layouts.app')

@section('title', 'Visão geral')
@section('section', 'Visão geral')

@section('content')
<div class="page-heading">
    <div>
        <h1>Visão geral</h1>
        <p class="page-description">Uma visão clara de todas as contas deste ambiente demonstrativo.</p>
    </div>
    <a class="button button-primary" href="{{ route('operacoes.deposito.form') }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6"/></svg>
        Novo depósito
    </a>
</div>

<section class="balance-panel" aria-labelledby="balance-title">
    <div class="balance-content">
        <div class="balance-topline">
            <div>
                <p class="balance-label" id="balance-title">Saldo total em contas</p>
                <x-valor-grafico :valor="$visao->saldoTotal" />
            </div>
        </div>
        <div class="balance-bottomline">
            <span>{{ count($visao->contas) }} {{ count($visao->contas) === 1 ? 'conta cadastrada' : 'contas cadastradas' }}</span>
            <span class="balance-note"><span></span> Valores de demonstração</span>
        </div>
    </div>
</section>

<div class="quick-actions" aria-label="Operações">
    <a href="{{ route('operacoes.deposito.form') }}" class="quick-action">
        <span class="action-icon action-blue"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6"/><path d="M4 20h16"/></svg></span>
        <span><strong>Depositar</strong><small>Adicionar saldo</small></span>
        <span class="action-arrow" aria-hidden="true">↗</span>
    </a>
    <a href="{{ route('operacoes.saque.form') }}" class="quick-action">
        <span class="action-icon action-amber"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m6-6-6 6-6-6"/><path d="M4 4h16"/></svg></span>
        <span><strong>Sacar</strong><small>Retirar da conta</small></span>
        <span class="action-arrow" aria-hidden="true">↗</span>
    </a>
    <a href="{{ route('operacoes.transferencia.form') }}" class="quick-action">
        <span class="action-icon action-violet"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15m-4-4 4 4-4 4M20 16H5m4-4-4 4 4 4"/></svg></span>
        <span><strong>Transferir</strong><small>Entre suas contas</small></span>
        <span class="action-arrow" aria-hidden="true">↗</span>
    </a>
    <a href="{{ route('cadastros') }}" class="quick-action">
        <span class="action-icon action-slate"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20M17 8h4m-2-2v4"/></svg></span>
        <span><strong>Cadastrar</strong><small>Cliente ou conta</small></span>
        <span class="action-arrow" aria-hidden="true">↗</span>
    </a>
</div>

<div class="content-grid">
    <section class="data-section" aria-labelledby="accounts-title">
        <div class="section-heading">
        <div><h2 id="accounts-title">Suas contas</h2></div>
            <a class="text-link" href="{{ route('cadastros') }}">Gerenciar contas <span aria-hidden="true">→</span></a>
        </div>
        @if (count($visao->contas) > 0)
            <div class="account-table-wrap">
                <table class="data-table">
                    <thead><tr><th>Conta</th><th>Titular</th><th>Tipo</th><th>Tributo mensal</th><th class="align-right">Saldo</th></tr></thead>
                    <tbody>
                    @foreach ($visao->contas as $conta)
                        <tr>
                            <td><span class="account-number">{{ $conta->numero() }}</span></td>
                            <td>{{ $conta->titular() }}</td>
                            <td><span class="type-label">{{ $conta->tipo() }}</span></td>
                            <td class="muted-cell">{{ $conta->calcularTributo()->formatar() }}</td>
                            <td class="align-right amount-cell">{{ $conta->saldo()->formatar() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state"><p>Nenhuma conta cadastrada.</p><a class="text-link" href="{{ route('cadastros') }}">Começar pelos cadastros →</a></div>
        @endif
        <div class="section-footnote"><span>TRIBUTOS ESTIMADOS / MÊS</span><strong>{{ $visao->tributosMensais->formatar() }}</strong></div>
    </section>

    <section class="data-section activity-section" aria-labelledby="activity-title">
        <div class="section-heading">
        <div><h2 id="activity-title">Movimentações recentes</h2></div>
            <a class="text-link" href="{{ route('extrato') }}">Extrato completo <span aria-hidden="true">→</span></a>
        </div>
        @if (count($visao->atividades) > 0)
            <ol class="activity-list">
                @foreach ($visao->atividades as $atividade)
                    <li>
                        <span class="activity-marker" aria-hidden="true"></span>
                        <span class="activity-copy"><strong>{{ $atividade->tipo->rotulo() }}</strong><small>{{ $atividade->numeroConta }} · {{ $atividade->titular }}</small></span>
                        <span class="activity-value">{{ $atividade->valor->formatar() }}</span>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="empty-state"><p>As movimentações aparecerão aqui.</p></div>
        @endif
    </section>
</div>
@endsection
