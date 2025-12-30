<?php

class Inventory {
	public string $entity;

	private array $_items = array();

	public function __construct(string $entity) {
		$this->entity = $entity;
	}

	public function add_item(InventoryItem $item) {
		array_push($this->_items, $item);
	}
}

class InventoryItem {
	public string $name;

	public function __construct(string $name) {
		$this->name = $name;
	}
}

function main() {
	$inventory = new Inventory("teachingcode.org");
	$inventory->add_item(new InventoryItem("Test"));
	include "db.php";
	print_r($inventory); die();
}

main();
