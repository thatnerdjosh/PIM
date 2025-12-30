<?php
namespace App;

/**
 * App-level configuration.
 */
final class Config
{
    /**
     * Base URL of the app (e.g. when deployed under a subdirectory).
     */
    public const BASE_URL = '';

    /**
     * Where inventory data is stored.
     * - 'session'  => in PHP session (design/dev mode, no DB required)
     * - 'db'       => MySQL via Core\\Database
     */
    public const INVENTORY_STORAGE = 'session';

    // --- Database configuration (used only when INVENTORY_STORAGE = 'db') ---

    public const DB_HOST = '127.0.0.1';
    public const DB_NAME = 'local';
    public const DB_USER = 'mysql';
    public const DB_PASSWORD = 'mysql';

    public static function dbDsn(): string
    {
        $host = getenv('DB_HOST') ?: self::DB_HOST;
        $db   = getenv('DB_NAME') ?: self::DB_NAME;
        return "mysql:host={$host};dbname={$db};charset=utf8mb4";
    }
}
