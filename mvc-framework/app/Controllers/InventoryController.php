<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\InventoryRepository;
use App\Models\InventoryRepositoryFactory;

class InventoryController extends Controller
{
    private InventoryRepository $inventory;

    public function __construct()
    {
        // Decide at runtime whether to use the session-backed or
        // DB-backed repository. Controllers and views don't care.
        $this->inventory = InventoryRepositoryFactory::make();
    }

    public function index(): void
    {
        $items = $this->inventory->all();

        $this->render('inventory/index', [
            'items' => $items,
        ]);
    }

    public function show(int $id): void
    {
        $item = $this->inventory->find($id);
        if ($item === null) {
            http_response_code(404);
            echo 'Item not found';
            return;
        }

        $this->render('inventory/show', [
            'item' => $item,
        ]);
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->render('inventory/index', [
                'items' => $this->inventory->all(),
                'error' => 'Name is required',
            ]);
            return;
        }

        $this->inventory->create($name);
        $this->redirect('/inventory');
    }
}
