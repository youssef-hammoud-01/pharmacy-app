<?php
session_start();
require 'db.php';

if ($_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prevent deleting own account
    $stmt = $conn->prepare("SELECT username FROM admins WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if ($row && $row['username'] !== $_SESSION['username']) {
        $del = $conn->prepare("DELETE FROM admins WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
    }
}

header("Location: view_admins.php");
exit;
?>
