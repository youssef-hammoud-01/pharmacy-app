<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'super_admin', 'pharmacist'])) {
    header("Location: login.php");
    exit;
}


$id = intval($_GET['id']);

if (isset($_POST['upload']) && isset($_FILES['image'])) {
    $img = $_FILES['image']['name'];
    $target = "uploads/" . basename($img);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("UPDATE products SET image_path = ? WHERE id = ?");
        $stmt->bind_param("si", $target, $id);
        $stmt->execute();
        $success = "Image uploaded.";
    } else {
        $error = "Failed to upload.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Product Image</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Upload Image for Product #<?= $id ?></h2>
    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required><br><br>
        <button type="submit" name="upload">Upload</button>
    </form>
</div>
</body>
</html>
