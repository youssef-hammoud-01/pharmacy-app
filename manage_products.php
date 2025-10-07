<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'pharmacist'])) {
    header("Location: login.php");
    exit;
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Manage Products</h2>
    <table>
        <tr>
            <th>Name</th><th>Price</th><th>Qty</th><th>Expiry</th><th>Actions</th>
        </tr>
        <?php while ($p = $products->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= number_format($p['price'], 2) ?></td>
            <td><?= $p['quantity'] ?></td>
            <td><?= $p['expiry_date'] ?></td>
            <td>
                <?php if ($_SESSION['role'] === 'admin'  || $_SESSION['role'] === 'super_admin' ): ?>
                    <a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a> |
                    <a href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a> |
                    <a href="upload_product.php?id=<?= $p['id'] ?>">Upload Image</a>
                <?php else: ?>
                    <em>View only</em>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
