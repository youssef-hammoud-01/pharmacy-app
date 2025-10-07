<?php
session_start();
require 'db.php';


if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'pharmacist'])) {
    header("Location: login.php");
    exit;
}


$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = floatval($_POST['price']);
    $qty = intval($_POST['quantity']);
    $expiry = $_POST['expiry_date'];

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, quantity=?, expiry_date=? WHERE id=?");
    $stmt->bind_param("ssdssi", $name, $desc, $price, $qty, $expiry, $id);
    $stmt->execute();
    $success = "Product updated!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Edit Product</h2>
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required><br><br>

        <label>Expiry Date:</label><br>
        <input type="date" name="expiry_date" value="<?= $product['expiry_date'] ?>" required><br><br>

        <button type="submit" name="update">Update Product</button>
    </form>
</div>
</body>
</html>
