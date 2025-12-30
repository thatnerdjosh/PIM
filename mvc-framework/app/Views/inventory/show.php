<?php /** @var App\Models\InventoryItem $item */ ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Item: <?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body>
<h1><?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?></h1>

<p>Item ID: <?php echo (int)$item->id; ?></p>

<p><a href="/inventory">Back to list</a></p>
</body>
</html>
