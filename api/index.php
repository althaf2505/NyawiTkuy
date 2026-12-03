
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Vercel filesystem is read-only.
// Use /tmp for Laravel writable storage.
$storagePath = '/tmp/storage';

// Create required Laravel storage directories.
$directories = [
    $storagePath,
    $storagePath . '/app/public',
    $storagePath . '/app/private',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
];

foreach ($directories as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Load Composer autoloader.
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel application.
/** @var Application $app */
$app = require __DIR__ . '/../bootstrap/app.php';

// Set writable storage path.
$app->useStoragePath($storagePath);

// Handle the HTTP request exactly once.
try {
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    error_log('PALMTRADE_BOOT_ERROR: ' . $e->getMessage());
    error_log($e->getTraceAsString());

    http_response_code(500);
    echo 'Application error. Check Vercel Runtime Logs.';
}
