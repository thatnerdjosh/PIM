<?php
namespace App\Models;

use App\Config;

final class InventoryRepositoryFactory
{
    public static function make(): InventoryRepository
    {
        $mode = getenv('INVENTORY_STORAGE') ?: Config::INVENTORY_STORAGE;

        return $mode === 'db'
            ? new DbInventoryRepository()
            : new SessionInventoryRepository();
    }
}
