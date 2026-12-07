<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contas', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->string('titular');
            $table->string('tipo', 16);
            $table->bigInteger('saldo_centavos');
            $table->bigInteger('limite_centavos')->nullable();
            $table->bigInteger('taxa_mensal_centavos')->nullable();
            $table->string('taxa_rendimento')->nullable();
            $table->unsignedTinyInteger('dia_aniversario')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contas');
    }
};
