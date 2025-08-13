<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sku_name = $_POST['sku_name'];
    $zone = $_POST['zone'];
    $rack = $_POST['rack'];

    $stmt = $pdo->prepare("UPDATE inventory SET sku_name = ?, zone = ?, rack = ? WHERE id = ?");
    $stmt->execute([$sku_name, $zone, $rack, $id]);

    header("Location: warehouse.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Edit Item</h2>
    <form method="POST">
        <input type="text" name="sku_name" value="<?= $item['sku_name'] ?>" required>
        <input type="text" name="zone" value="<?= $item['zone'] ?>" required>
        <input type="text" name="rack" value="<?= $item['rack'] ?>" required>
        <button type="submit">Update Item</button>
        <a href="warehouse.php">Back</a>
    </form>
</body>
</html>