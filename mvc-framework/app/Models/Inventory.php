<?php
namespace App\Models;

/**
 * Legacy alias kept for backwards compatibility.
 *
 * New code should type-hint against InventoryRepository and obtain
 * an instance via InventoryRepositoryFactory.
 */
class Inventory extends SessionInventoryRepository
{
}
