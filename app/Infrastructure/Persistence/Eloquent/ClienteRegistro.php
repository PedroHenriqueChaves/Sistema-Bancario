<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class ClienteRegistro extends Model
{
    protected $table = 'clientes';

    protected $fillable = ['nome', 'cpf'];

    /** @return HasMany<ContaRegistro, $this> */
    public function contas(): HasMany
    {
        return $this->hasMany(ContaRegistro::class, 'cliente_id');
    }
}
