<?php
namespace App\Models;

use Core\Database;

/**
 * Database-backed inventory repository.
 *
 * Requires a MySQL table like:
 *
 *   CREATE TABLE inventory_items (
 *       id   INT AUTO_INCREMENT PRIMARY KEY,
 *       name VARCHAR(255) NOT NULL
 *   );
 */
class DbInventoryRepository implements InventoryRepository
{
    /** @return InventoryItem[] */
    public function all(): array
    {
        $stmt = Database::pdo()->query('SELECT id, name FROM inventory_items ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        return array_map(
            fn(array $r) => new InventoryItem((int)$r['id'], $r['name']),
            $rows
        );
    }

    public function find(int $id): ?InventoryItem
    {
        $stmt = Database::pdo()->prepare('SELECT id, name FROM inventory_items WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new InventoryItem((int)$row['id'], $row['name']);
    }

    public function create(string $name): InventoryItem
    {
        $stmt = Database::pdo()->prepare('INSERT INTO inventory_items (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);

        $id = (int)Database::pdo()->lastInsertId();
        return new InventoryItem($id, $name);
    }
}
