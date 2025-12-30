<?php
namespace App\Models;

interface InventoryRepository
{
    /** @return InventoryItem[] */
    public function all(): array;

    public function find(int $id): ?InventoryItem;

    public function create(string $name): InventoryItem;
}
