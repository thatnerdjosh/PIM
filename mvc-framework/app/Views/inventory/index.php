<?php /** @var App\Models\InventoryItem[] $items */ ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory</title>
</head>
<body>
<h1>Inventory for teachingcode.org</h1>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<ul>
    <?php foreach ($items as $item): ?>
        <li>
            <?php echo htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8'); ?>
            (<a href="/inventory/show/<?php echo (int)$item->id; ?>">details</a>)
        </li>
    <?php endforeach; ?>
</ul>

<form method="post" action="/inventory">
    <label>
        New item name:
        <input type="text" name="name">
    </label>
    <button type="submit">Add</button>
</form>
</body>
</html>
