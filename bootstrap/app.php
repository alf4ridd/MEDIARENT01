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
];

foreach ($bawaan as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// SEMENTARA: diagnosa error
if (($_GET['cek'] ?? '') === 'cekerror456') {
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle(Request::capture());

    $teks = 'Status: '.$response->getStatusCode()."\n";

    if ($e = $response->exception ?? null) {
        $teks .= get_class($e).': '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine();
    }

    foreach (['DB_PASSWORD', 'APP_KEY', 'GOOGLE_CLIENT_SECRET', 'MAIL_PASSWORD'] as $k) {
        if ($rahasia = getenv($k)) {
            $teks = str_replace($rahasia, '***', $teks);
        }
    }

    header('Content-Type: text/plain', true, 200);
    echo $teks;
    return;
}

$app->handleRequest(Request::capture());