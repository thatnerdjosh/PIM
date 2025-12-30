<?php
namespace App\Models;

/**
 * Inventory repository backed by PHP session data.
 *
 * This keeps development fluid: no real DB is required during
 * the design phase, but items persist across HTTP requests for
 * a single browser session. Later we can swap this for a
 * DB-backed implementation without touching controllers/views.
 */
class SessionInventoryRepository implements InventoryRepository
{
    private const SESSION_ITEMS_KEY = 'inventory_items';
    private const SESSION_NEXT_ID_KEY = 'inventory_next_id';

    public function __construct()
    {
        // Seed with a sample item to make first-run UX nicer.
        $items = $this->getStore();
        if (empty($items)) {
            $this->create('Sample item');
        }
    }

    /**
     * @return InventoryItem[]
     */
    public function all(): array
    {
        return array_values($this->getStore());
    }

    public function find(int $id): ?InventoryItem
    {
        $items = $this->getStore();
        return $items[$id] ?? null;
    }

    public function create(string $name): InventoryItem
    {
        $items =& $this->getStore();
        $nextId = $this->getNextId();

        $item = new InventoryItem($nextId, $name);
        $items[$nextId] = $item;

        $this->setNextId($nextId + 1);

        return $item;
    }

    /** @return array<int, InventoryItem> */
    private function &getStore(): array
    {
        if (!isset($_SESSION[self::SESSION_ITEMS_KEY]) || !is_array($_SESSION[self::SESSION_ITEMS_KEY])) {
            $_SESSION[self::SESSION_ITEMS_KEY] = [];
        }

        // Ensure everything in the store is a valid InventoryItem; if not,
        // drop it so views/controllers don't see incomplete objects.
        foreach ($_SESSION[self::SESSION_ITEMS_KEY] as $id => $value) {
            if (!$value instanceof InventoryItem) {
                unset($_SESSION[self::SESSION_ITEMS_KEY][$id]);
            }
        }

        /** @var array<int, InventoryItem> $store */
        $store =& $_SESSION[self::SESSION_ITEMS_KEY];
        return $store;
    }

    private function getNextId(): int
    {
        if (!isset($_SESSION[self::SESSION_NEXT_ID_KEY])) {
            $_SESSION[self::SESSION_NEXT_ID_KEY] = 1;
        }
        return (int)$_SESSION[self::SESSION_NEXT_ID_KEY];
    }

    private function setNextId(int $nextId): void
    {
        $_SESSION[self::SESSION_NEXT_ID_KEY] = $nextId;
    }
}
