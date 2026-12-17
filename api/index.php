<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Di Vercel hanya folder /tmp yang bisa ditulis
$bawaan = [
    'VIEW_COMPILED_PATH' => '/tmp',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'database',
    'CACHE_DRIVER' => 'database',
];

foreach ($bawaan as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// SEMENTARA: mode diagnosa, aktif hanya di browser yang membuka ?cek=cekerror456
$kunci = 'cekerror456';

if (($_GET['cek'] ?? '') === $kunci) {
    setcookie('cekdebug', $kunci, time() + 3600, '/', '', true, true);
    $_COOKIE['cekdebug'] = $kunci;
}

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Request::capture();
$response = $kernel->handle($request);

if (($_COOKIE['cekdebug'] ?? '') === $kunci && $response->getStatusCode() >= 500) {
    $e = $response->exception ?? null;
    $teks = $e
        ? get_class($e).': '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine()
        : 'Error tanpa pesan';

    foreach (['DB_PASSWORD', 'APP_KEY', 'GOOGLE_CLIENT_SECRET', 'MAIL_PASSWORD'] as $k) {
        if ($rahasia = getenv($k)) {
            $teks = str_replace($rahasia, '***', $teks);
        }
    }

    header('Content-Type: text/plain', true, 500);
    echo $teks;
} else {
    $response->send();
}

$kernel->terminate($request, $response);