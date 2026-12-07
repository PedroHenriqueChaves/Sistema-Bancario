<?php

declare(strict_types=1);

$raiz = dirname(__DIR__);
$arquivoAmbiente = $raiz.'/.env';

if (! is_file($arquivoAmbiente) && ! copy($raiz.'/.env.example', $arquivoAmbiente)) {
    throw new RuntimeException('Não foi possível criar o arquivo .env.');
}

$ambiente = file_get_contents($arquivoAmbiente);

if ($ambiente === false || ! preg_match('/^APP_KEY=(.*)$/m', $ambiente, $correspondencia)) {
    throw new RuntimeException('O arquivo .env precisa declarar APP_KEY.');
}

if (trim($correspondencia[1], " \t\n\r\0\x0B\"'") === '') {
    $chave = 'base64:'.base64_encode(random_bytes(32));
    $ambiente = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY='.$chave, $ambiente, 1);

    if ($ambiente === null || file_put_contents($arquivoAmbiente, $ambiente) === false) {
        throw new RuntimeException('Não foi possível gravar APP_KEY no arquivo .env.');
    }
}

$arquivoBanco = $raiz.'/database/database.sqlite';
$banco = fopen($arquivoBanco, 'c');

if ($banco === false) {
    throw new RuntimeException('Não foi possível criar o banco SQLite.');
}

fclose($banco);

$comando = [
    PHP_BINARY,
    $raiz.'/artisan',
    'migrate',
    '--seed',
    '--force',
];
$linhaComando = implode(' ', array_map('escapeshellarg', $comando));
passthru($linhaComando, $codigoSaida);
exit($codigoSaida);
