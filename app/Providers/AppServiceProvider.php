<?php

declare(strict_types=1);

namespace App\Providers;

use App\Application\Contracts\ClienteRepositorio;
use App\Application\Contracts\ContaRepositorio;
use App\Application\Contracts\Transacao;
use App\Infrastructure\Persistence\Eloquent\ClienteRepositorioEloquent;
use App\Infrastructure\Persistence\Eloquent\ContaRepositorioEloquent;
use App\Infrastructure\Persistence\Eloquent\TransacaoBanco;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ClienteRepositorio::class, ClienteRepositorioEloquent::class);
        $this->app->bind(ContaRepositorio::class, ContaRepositorioEloquent::class);
        $this->app->bind(Transacao::class, TransacaoBanco::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
