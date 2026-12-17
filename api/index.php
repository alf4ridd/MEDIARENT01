<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

function nilai($k) {
    return getenv($k) ?: ($_ENV[$k] ?? $_SERVER[$k] ?? '');
}

function aman($teks) {
    foreach (['DB_PASSWORD', 'APP_KEY'] as $k) {
        if (nilai($k)) $teks = str_replace(nilai($k), '***', $teks);
    }
    return $teks;
}

$cek = ($_GET['cek'] ?? '') === 'mediarent123';

if ($cek) {
    header('Content-Type: text/plain');
    echo 'PHP: '.PHP_VERSION."\n";
    echo 'pdo_pgsql: '.(extension_loaded('pdo_pgsql') ? 'ada' : 'TIDAK ADA')."\n";
    echo 'vendor: '.(file_exists(__DIR__.'/../vendor/autoload.php') ? 'ada' : 'TIDAK ADA')."\n";
    echo 'manifest: '.(file_exists(__DIR__.'/../public/build/manifest.json') ? 'ada' : 'TIDAK ADA')."\n";
    foreach (['APP_KEY', 'DB_CONNECTION', 'DB_HOST', 'DB_USERNAME', 'DB_PASSWORD', 'VIEW_COMPILED_PATH'] as $k) {
        echo $k.': '.(nilai($k) ? 'terisi' : 'KOSONG')."\n";
    }
}

try {
    require __DIR__.'/../vendor/autoload.php';
    $app = require __DIR__.'/../bootstrap/app.php';

    if (! $cek) {
        $app->handleRequest(Request::capture());
        return;
    }

    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle(Request::create('/', 'GET'));
    echo 'Status halaman: '.$response->getStatusCode()."\n";

    if (! empty($response->exception)) {
        $e = $response->exception;
        echo aman('ERROR: '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine())."\n";
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo $cek ? aman('ERROR: '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine()) : 'Server error';
}