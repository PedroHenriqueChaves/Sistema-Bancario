<?php declare(strict_types=1); ?>
@extends('layouts.app')

@section('title', 'Cadastros')
@section('section', 'Cadastros')

@section('content')
<div class="page-heading">
    <div><h1>Clientes e contas</h1><p class="page-description">Crie registros demonstrativos para explorar as operações do sistema.</p></div>
</div>
<div class="registration-grid">
    <section class="form-panel">
        <div class="form-panel-heading"><div><h2>Novo cliente</h2><p>CPF de demonstração, sem verificação dos dígitos.</p></div></div>
        <form method="post" action="{{ route('clientes.store') }}" class="bank-form">
            @csrf
            <div class="field"><label for="nome">Nome</label><input id="nome" name="nome" type="text" value="{{ old('nome') }}" required maxlength="120" autocomplete="off" aria-invalid="{{ $errors->has('nome') ? 'true' : 'false' }}">@error('nome')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="cpf">CPF</label><input id="cpf" name="cpf" type="text" value="{{ old('cpf') }}" required maxlength="20" placeholder="000.000.000-00" autocomplete="off" aria-invalid="{{ $errors->has('cpf') ? 'true' : 'false' }}">@error('cpf')<p class="field-error">{{ $message }}</p>@enderror</div>
            <button class="button button-primary" type="submit">Cadastrar cliente</button>
        </form>
    </section>
    <section class="form-panel">
        <div class="form-panel-heading"><div><h2>Nova conta corrente</h2><p>Taxa mensal e limite são valores em reais.</p></div></div>
        <form method="post" action="{{ route('contas.corrente.store') }}" class="bank-form">
            @csrf
            <div class="field"><label for="cc-cliente">Cliente</label><select id="cc-cliente" name="cliente_id" required><option value="">Selecione um cliente</option>@foreach ($clientes as $cliente)<option value="{{ $cliente['id'] }}">{{ $cliente['nome'] }} · {{ $cliente['cpf'] }}</option>@endforeach</select></div>
            <div class="field-grid">
                <div class="field"><label for="cc-numero">Número</label><input id="cc-numero" name="numero" type="text" placeholder="003-3" required maxlength="64"></div>
                <div class="field"><label for="cc-titular">Titular</label><input id="cc-titular" name="titular" type="text" required maxlength="120"></div>
                <div class="field"><label for="cc-saldo">Saldo inicial</label><input id="cc-saldo" name="saldo_inicial" type="text" inputmode="decimal" placeholder="0,00" required maxlength="32"></div>
                <div class="field"><label for="cc-limite">Cheque especial</label><input id="cc-limite" name="limite" type="text" inputmode="decimal" placeholder="0,00" required maxlength="32"></div>
                <div class="field"><label for="cc-taxa">Taxa mensal</label><input id="cc-taxa" name="taxa_mensal" type="text" inputmode="decimal" placeholder="0,00" required maxlength="32"></div>
            </div>
            <button class="button button-primary" type="submit">Criar conta corrente</button>
        </form>
    </section>
    <section class="form-panel">
        <div class="form-panel-heading"><div><h2>Nova conta poupança</h2><p>Rendimento e dia de aniversário configuram a poupança.</p></div></div>
        <form method="post" action="{{ route('contas.poupanca.store') }}" class="bank-form">
            @csrf
            <div class="field"><label for="cp-cliente">Cliente</label><select id="cp-cliente" name="cliente_id" required><option value="">Selecione um cliente</option>@foreach ($clientes as $cliente)<option value="{{ $cliente['id'] }}">{{ $cliente['nome'] }} · {{ $cliente['cpf'] }}</option>@endforeach</select></div>
            <div class="field-grid">
                <div class="field"><label for="cp-numero">Número</label><input id="cp-numero" name="numero" type="text" placeholder="004-4" required maxlength="64"></div>
                <div class="field"><label for="cp-titular">Titular</label><input id="cp-titular" name="titular" type="text" required maxlength="120"></div>
                <div class="field"><label for="cp-saldo">Saldo inicial</label><input id="cp-saldo" name="saldo_inicial" type="text" inputmode="decimal" placeholder="0,00" required maxlength="32"></div>
                <div class="field"><label for="cp-taxa">Taxa de rendimento</label><input id="cp-taxa" name="taxa_rendimento" type="text" inputmode="decimal" placeholder="0,005" required maxlength="32"></div>
                <div class="field"><label for="cp-dia">Dia de aniversário</label><input id="cp-dia" name="dia_aniversario" type="number" min="1" max="28" required></div>
            </div>
            <button class="button button-primary" type="submit">Criar conta poupança</button>
        </form>
    </section>
    <section class="data-section registered-clients">
        <div class="section-heading"><div><h2>Clientes cadastrados</h2></div><span class="count-pill">{{ count($clientes) }}</span></div>
        @forelse ($clientes as $cliente)
            <div class="client-row"><span class="client-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($cliente['nome'], 0, 1)) }}</span><span><strong>{{ $cliente['nome'] }}</strong><small>{{ $cliente['cpf'] }}</small></span></div>
        @empty
            <div class="empty-state"><p>Nenhum cliente cadastrado ainda.</p></div>
        @endforelse
    </section>
</div>
@endsection
