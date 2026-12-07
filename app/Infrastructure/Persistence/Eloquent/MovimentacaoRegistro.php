<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class MovimentacaoRegistro extends Model
{
    protected $table = 'movimentacoes';

    public $timestamps = false;

    protected $fillable = [
        'conta_id',
        'data_hora',
        'tipo',
        'valor_centavos',
        'saldo_apos_centavos',
        'descricao',
    ];

    protected function casts(): array
    {
        return [
            'data_hora' => 'immutable_datetime',
            'valor_centavos' => 'integer',
            'saldo_apos_centavos' => 'integer',
        ];
    }

    /** @return BelongsTo<ContaRegistro, $this> */
    public function conta(): BelongsTo
    {
        return $this->belongsTo(ContaRegistro::class, 'conta_id');
    }
}
