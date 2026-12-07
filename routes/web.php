<?php

declare(strict_types=1);

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExtratoController;
use App\Http\Controllers\OperacaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('painel');
Route::get('/cadastros', [CadastroController::class, 'index'])->name('cadastros');
Route::post('/clientes', [CadastroController::class, 'criarCliente'])->name('clientes.store');
Route::post('/contas/corrente', [CadastroController::class, 'criarContaCorrente'])->name('contas.corrente.store');
Route::post('/contas/poupanca', [CadastroController::class, 'criarContaPoupanca'])->name('contas.poupanca.store');
Route::get('/operacoes/deposito', [OperacaoController::class, 'deposito'])->name('operacoes.deposito.form');
Route::post('/operacoes/deposito', [OperacaoController::class, 'depositar'])->name('operacoes.deposito');
Route::get('/operacoes/saque', [OperacaoController::class, 'saque'])->name('operacoes.saque.form');
Route::post('/operacoes/saque', [OperacaoController::class, 'sacar'])->name('operacoes.saque');
Route::get('/operacoes/transferencia', [OperacaoController::class, 'transferencia'])->name('operacoes.transferencia.form');
Route::post('/operacoes/transferencia', [OperacaoController::class, 'transferir'])->name('operacoes.transferencia');
Route::post('/operacoes/rendimento', [OperacaoController::class, 'aplicarRendimento'])->name('operacoes.rendimento');
Route::get('/extrato', ExtratoController::class)->name('extrato');
