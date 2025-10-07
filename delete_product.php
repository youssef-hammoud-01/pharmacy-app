<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'pharmacist'])) {
    header("Location: login.php");
    exit;
}


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: manage_products.php");
exit;
?>
