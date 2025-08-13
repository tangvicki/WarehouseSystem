<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Search Feature
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM inventory WHERE 
          sku_name LIKE :search OR  
          zone LIKE :search OR 
          rack LIKE :search";
$stmt = $pdo->prepare($query);
$stmt->execute(['search' => "%$search%"]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Warehouse Inventory</h1>

    <form method="GET">
    <input type="text" name="search" placeholder="Search SKU, Zone, Rack" value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<!-- Buttons for Add New Item and Logout with different colors -->
<form action="add_item.php" method="GET" style="display: inline;">
    <button type="submit" class="add-button">Add New Item</button>
</form>

<form action="logout.php" method="POST" style="display: inline;">
    <button type="submit" class="logout-button">Logout</button>
</form>

    <table>
        <tr>
            <th>SKU Name</th>
            <th>Zone</th>
            <th>Rack</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($items as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['sku_name']) ?></td>
            <td><?= htmlspecialchars($row['zone']) ?></td>
            <td><?= htmlspecialchars($row['rack']) ?></td>
            <td>
                <a href="edit_item.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_item.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>