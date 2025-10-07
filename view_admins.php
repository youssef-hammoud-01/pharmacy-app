<?php
session_start();
require 'db.php';

if ($_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

$result = $conn->query("SELECT * FROM admins");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Admins</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Admin List</h2>
    <table>
        <tr>
            <th>ID</th><th>Username</th><th>Role</th><th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <?php if ($row['username'] !== $_SESSION['username']): ?>
                        <a href="delete_admin.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    <?php else: ?>
                        <em>Current User</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
