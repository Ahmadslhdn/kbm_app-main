<?php
// Run Laravel migrations via PHP script
// Usage: php scripts/run_migrate.php
$basePath = dirname(__DIR__);
require $basePath . '/vendor/autoload.php';

$app = require_once $basePath . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$status = $kernel->call('migrate', ['--force' => true]);
exit($status);
?>
