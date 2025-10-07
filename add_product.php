
<?php
session_start();
require 'db.php';

// Access control: Only admin and super_admin can add
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    header("Location: dashboard.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $expiry_date = $_POST['expiry_date'];

    // Prepare and insert
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, quantity, expiry_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $name, $description, $price, $quantity, $expiry_date);

    if ($stmt->execute()) {
        $success = "✅ Product added successfully!";
    } else {
        $error = "❌ Failed to add product: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Add New Product</h2>

    <?php if (isset($success)) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Product Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" rows="3" required></textarea><br><br>

        <label>Price (e.g., 10.00):</label><br>
        <input type="number" name="price" step="0.01" required><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" required><br><br>

        <label>Expiry Date:</label><br>
        <input type="date" name="expiry_date" required><br><br>

        <button type="submit" name="add">Add Product</button>
    </form>

    <br>
    <a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
