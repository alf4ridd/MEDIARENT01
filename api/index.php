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

function aman($teks) {
    foreach (['DB_PASSWORD', 'APP_KEY'] as $k) {
        if (getenv($k)) $teks = str_replace(getenv($k), '***', $teks);
    }
    return $teks;
}

$cek = ($_GET['cek'] ?? '') === 'mediarent123';

if ($cek) {
    header('Content-Type: text/plain');
    register_shutdown_function(function () {
        $e = error_get_last();
        if ($e) echo aman("\nTERAKHIR: {$e['message']} @ {$e['file']}:{$e['line']}");
    });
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
        echo aman('ERROR: '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine());
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo $cek ? aman('ERROR: '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine()) : 'Server error';
}