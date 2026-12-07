<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimentacoes', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('conta_id')->constrained('contas')->cascadeOnDelete();
            $table->dateTime('data_hora');
            $table->string('tipo', 32);
            $table->bigInteger('valor_centavos');
            $table->bigInteger('saldo_apos_centavos');
            $table->string('descricao');
            $table->index(['conta_id', 'data_hora']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimentacoes');
    }
};
