<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Services\BancoAplicacao;
use Illuminate\Contracts\View\View;

final class DashboardController extends Controller
{
    public function __invoke(BancoAplicacao $banco): View
    {
        return view('dashboard', [
            'visao' => $banco->visaoGeral(),
        ]);
    }
}
