<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class ContaRegistro extends Model
{
    protected $table = 'contas';

    protected $fillable = [
        'cliente_id',
        'numero',
        'titular',
        'tipo',
        'saldo_centavos',
        'limite_centavos',
        'taxa_mensal_centavos',
        'taxa_rendimento',
        'dia_aniversario',
    ];

    protected function casts(): array
    {
        return [
            'saldo_centavos' => 'integer',
            'limite_centavos' => 'integer',
            'taxa_mensal_centavos' => 'integer',
            'dia_aniversario' => 'integer',
        ];
    }

    /** @return BelongsTo<ClienteRegistro, $this> */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(ClienteRegistro::class, 'cliente_id');
    }

    /** @return HasMany<MovimentacaoRegistro, $this> */
    public function movimentacoes(): HasMany
    {
        return $this->hasMany(MovimentacaoRegistro::class, 'conta_id');
    }
}
