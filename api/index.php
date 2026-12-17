<?php

// Kirim semua error PHP ke log Vercel
$_ENV['LOG_CHANNEL'] = $_SERVER['LOG_CHANNEL'] = 'stderr';
putenv('LOG_CHANNEL=stderr');

register_shutdown_function(function () {
    $e = error_get_last();
    if ($e) {
        file_put_contents('php://stderr', "DEBUG-FATAL: {$e['message']} @ {$e['file']}:{$e['line']}\n");
    }
});

try {
    define('LARAVEL_START', microtime(true));

    require __DIR__.'/../vendor/autoload.php';

    $app = require_once __DIR__.'/../bootstrap/app.php';

    $app->handleRequest(Illuminate\Http\Request::capture());
} catch (Throwable $e) {
    http_response_code(500);
    file_put_contents('php://stderr', "DEBUG-ERROR: {$e->getMessage()} @ {$e->getFile()}:{$e->getLine()}\n");
    echo 'Error, cek log.';
}