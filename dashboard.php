<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION['role'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Welcome, <?= $_SESSION['username'] ?> (<?= $role ?>)</h2>
    <ul>
        <?php if ($role === 'super_admin'): ?>
            <li><a href="create_admin.php">Create Admin</a></li>
            <li><a href="view_admins.php">View Admins</a></li>
        <?php endif; ?>

        <?php if (in_array($role, ['admin', 'super_admin'])): ?>
            <li><a href="add_product.php">Add Product</a></li>
        <?php endif; ?>

        <?php if (in_array($role, ['admin', 'super_admin', 'pharmacist'])): ?>
            <li><a href="manage_products.php">Manage Products</a></li>
        <?php endif; ?>
        <?php if (in_array($_SESSION['role'], ['pharmacist', 'admin', 'super_admin'])): ?>
            <li><a href="pay_product.php">Sell Product</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
</body>
</html>
