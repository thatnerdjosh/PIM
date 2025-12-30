<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Simple PSR-4-style autoloader for Core and App namespaces.
spl_autoload_register(function (string $class): void {
    $prefixes = [
        'Core\\' => __DIR__ . '/',
        'App\\'  => __DIR__ . '/../app/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($class, $prefix, $len) !== 0) {
            continue;
        }

        $relative = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// Simple session-based state so in-memory models can persist
// across requests during the design phase.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// If inventory storage is configured as 'db', bootstrap the database
// connection once for the request. When using 'session' storage, the
// DB layer is completely skipped.
use App\Config;
use Core\Database;

$storageMode = getenv('INVENTORY_STORAGE') ?: Config::INVENTORY_STORAGE;
if ($storageMode === 'db') {
    Database::init(Config::dbDsn(), Config::DB_USER, Config::DB_PASSWORD);
}
