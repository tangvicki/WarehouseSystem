<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sku_name = $_POST['sku_name'];
    $zone = $_POST['zone'];
    $rack = $_POST['rack'];

    $stmt = $pdo->prepare("INSERT INTO inventory (sku_name, zone, rack) VALUES (?, ?, ?)");
    $stmt->execute([$sku_name, $zone, $rack]);

    header("Location: warehouse.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Item</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Add New Item</h2>
    <form method="POST">
        <input type="text" name="sku_name" placeholder="SKU Name" required>
        <input type="text" name="zone" placeholder="Zone" required>
        <input type="text" name="rack" placeholder="Rack" required>
        <button type="submit">Add Item</button>
        <a href="warehouse.php">Back</a>
    </form>
</body>
</html>