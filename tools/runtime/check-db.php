<?php

// CLI-only connection check. No session, route, schema or user data changes.
if (PHP_SAPI !== 'cli') {
    exit(1);
}
try {
    $root = dirname(__DIR__, 2);
    require $root.'/vendor/autoload.php';
    $app = require $root.'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $connection = $app->make('db')->connection();
    exit($connection->getDriverName() === 'mysql'
        && $connection->selectOne('select database() as db')->db === 'backend_lab' ? 0 : 1);
} catch (Throwable) {
    exit(1);
}
