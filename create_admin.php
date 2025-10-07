<?php
session_start();
require 'db.php';

if ($_SESSION['role'] !== 'super_admin') {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO admins (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();
    $success = "Admin created successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Create Admin</h2>
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="pharmacist">Pharmacist</option>
        </select><br><br>

        <button type="submit" name="create">Create</button>
    </form>
</div>
</body>
</html>
