<?php
/**
 * artisan-terminal.php — for placement DIRECTLY in Laravel project ROOT
 * (same folder as vendor/, bootstrap/, public/ — NOT inside public/)
 * ⚠️ SECURITY: Use once, then DELETE this file from the server via FTP.
 */

// 🔒 CHANGE THIS to a long random string before uploading
$secret = 'Baseline@123';

if (!isset($_GET['key']) || !hash_equals($secret, $_GET['key'])) {
    http_response_code(403);
    die('Forbidden — invalid or missing key.');
}

// 🔥 Paths fixed for root-level placement (no '../')
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

$commands = [
    'optimize_clear' => 'optimize:clear',
    'cache_clear'    => 'cache:clear',
    'config_clear'   => 'config:clear',
    'route_clear'    => 'route:clear',
    'view_clear'     => 'view:clear',
    'event_clear'    => 'event:clear',
];

$action = $_GET['run'] ?? null;

echo "<!DOCTYPE html><html><head><title>Deploy Tools</title>";
echo "<style>body{font-family:sans-serif;background:#1e1e1e;color:#ddd;padding:30px;}
pre{background:#111;color:#0f0;padding:20px;border-radius:8px;white-space:pre-wrap;}
a{display:inline-block;margin:4px 8px 4px 0;padding:8px 14px;background:#6C3EF4;color:#fff;
text-decoration:none;border-radius:6px;font-size:14px;}
a:hover{background:#4A1FB8;}
h2{color:#fff;}</style></head><body>";
echo "<h2>Laravel Deploy Tools (root placement)</h2>";

if ($action) {
    echo "<pre>";

    if ($action === 'all') {
        foreach ($commands as $cmd) {
            echo "\$ php artisan {$cmd}\n";
            Artisan::call($cmd);
            echo Artisan::output() . "\n";
        }
    } elseif (isset($commands[$action])) {
        $cmd = $commands[$action];
        echo "\$ php artisan {$cmd}\n";
        Artisan::call($cmd);
        echo Artisan::output() . "\n";
    } elseif ($action === 'npm_build') {
        if (function_exists('shell_exec')) {
            $output = shell_exec('cd ' . escapeshellarg(__DIR__) . ' && npm run build 2>&1');
            echo htmlspecialchars($output ?: "(No output — shell_exec ran but returned nothing. Node/npm may not be installed here.)");
        } else {
            echo "shell_exec() is disabled on this server.\nRun 'npm run build' locally instead, then FTP-upload the 'public/build' folder.";
        }
    } elseif ($action === 'npm_dev') {
        if (function_exists('shell_exec')) {
            echo "⚠️ 'npm run dev' is a long-running watch process — it does not exit on its own.\n";
            echo "Attempting to start it in the background (log: npm-dev.log)...\n\n";
            $logFile = escapeshellarg(__DIR__ . '/npm-dev.log');
            $cmd = 'cd ' . escapeshellarg(__DIR__) . ' && nohup npm run dev > ' . $logFile . ' 2>&1 & echo STARTED';
            $output = shell_exec($cmd);
            echo htmlspecialchars($output ?: "(No output returned.)");
            echo "\n\n⚠️ NOTE: On most shared hosting (PHP-FPM/CGI), background processes are killed when the request ends — this often will NOT keep running. If it doesn't work, that's expected here. Use 'npm run build' for deployment instead.";
        } else {
            echo "shell_exec() is disabled on this server. 'npm run dev' cannot be started remotely — it's meant for local development anyway.";
        }
    } elseif ($action === 'composer_autoload') {
        if (function_exists('shell_exec')) {
            $output = shell_exec('cd ' . escapeshellarg(__DIR__) . ' && composer dump-autoload -o 2>&1');
            echo htmlspecialchars($output ?: "(No output — shell_exec ran but returned nothing. 'composer' command may not be available in this environment.)");
        } else {
            echo "shell_exec() is disabled on this server.\nRun 'composer dump-autoload -o' locally instead, then FTP-upload the updated 'vendor/' folder.";
        }
    } else {
        echo "Unknown command.";
    }

    echo "</pre><hr>";
}

echo "<p><strong>Clear commands:</strong></p>";
echo "<a href='?key={$secret}&run=all'>Run ALL clear commands</a><br><br>";
foreach ($commands as $key => $cmd) {
    echo "<a href='?key={$secret}&run={$key}'>php artisan {$cmd}</a>";
}
echo "<p style='margin-top:20px;'><strong>Build / Autoload:</strong></p>";
echo "<a href='?key={$secret}&run=npm_build'>npm run build</a>";
echo "<a href='?key={$secret}&run=npm_dev'>npm run dev</a>";
echo "<a href='?key={$secret}&run=composer_autoload'>composer dump-autoload</a>";
echo "<p style='margin-top:30px;color:#f66;'>Remember to DELETE this file after use.</p>";
echo "</body></html>";