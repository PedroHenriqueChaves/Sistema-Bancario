<?php declare(strict_types=1); ?>
@extends('layouts.app')

@section('title', $titulo)
@section('section', $titulo)

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ $titulo }}</h1>
        <p class="page-description">{{ $descricao }}</p>
    </div>
    <a class="button button-quiet" href="{{ route('painel') }}">Voltar ao painel</a>
</div>

<section class="form-panel">
    <div class="form-panel-heading">
        <div><h2>Dados da operação</h2><p>Preencha os campos. A validação acontece no servidor.</p></div>
    </div>
    <form method="post" action="{{ $action }}" class="bank-form">
        @csrf
        @if ($operacao === 'transferencia')
            <div class="field-grid">
                <div class="field">
                    <label for="origem">Conta de origem</label>
                    <select id="origem" name="origem" required aria-invalid="{{ $errors->has('origem') ? 'true' : 'false' }}">
                        <option value="">Selecione a conta</option>
                        @foreach ($contas as $conta)<option value="{{ $conta->numero() }}" @selected(old('origem') === $conta->numero())>{{ $conta->numero() }} · {{ $conta->titular() }} — {{ $conta->saldo()->formatar() }}</option>@endforeach
                    </select>
                    @error('origem')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="destino">Conta de destino</label>
                    <select id="destino" name="destino" required aria-invalid="{{ $errors->has('destino') ? 'true' : 'false' }}">
                        <option value="">Selecione a conta</option>
                        @foreach ($contas as $conta)<option value="{{ $conta->numero() }}" @selected(old('destino') === $conta->numero())>{{ $conta->numero() }} · {{ $conta->titular() }}</option>@endforeach
                    </select>
                    @error('destino')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
        @else
            <div class="field">
                <label for="conta">Conta</label>
                <select id="conta" name="conta" required aria-invalid="{{ $errors->has('conta') ? 'true' : 'false' }}">
                    <option value="">Selecione a conta</option>
                    @foreach ($contas as $conta)<option value="{{ $conta->numero() }}" @selected(old('conta') === $conta->numero())>{{ $conta->numero() }} · {{ $conta->titular() }} — {{ $conta->saldo()->formatar() }}</option>@endforeach
                </select>
                @error('conta')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        @endif
        <div class="field">
            <label for="valor">Valor</label>
            <div class="input-with-prefix"><span>R$</span><input id="valor" name="valor" type="text" inputmode="decimal" autocomplete="off" placeholder="0,00" value="{{ old('valor') }}" required maxlength="32" aria-invalid="{{ $errors->has('valor') ? 'true' : 'false' }}"></div>
            <p class="field-hint">Use vírgula ou ponto para separar os centavos. O valor precisa ser maior que zero.</p>
            @error('valor')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ $operacao === 'transferencia' ? 'Confirmar transferência' : ($operacao === 'saque' ? 'Confirmar saque' : 'Confirmar depósito') }}</button>
            <span class="safe-note"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 2.9 8 7 10 4.1-2 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg> Operação protegida contra valores inválidos</span>
        </div>
    </form>
</section>
<aside class="rule-note"><strong>Regra do sistema</strong><p>{{ $operacao === 'saque' ? 'O saque não pode exceder o saldo. O limite de cheque especial cadastrado não altera essa regra.' : ($operacao === 'transferencia' ? 'A origem e o destino devem ser contas distintas, e a origem precisa ter saldo suficiente.' : 'Depósitos aceitam apenas valores positivos, arredondados para centavos.') }}</p></aside>
@endsection
