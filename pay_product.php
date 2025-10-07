<?php
session_start();
require 'db.php';

// Allow only pharmacist or admin
if (!isset($_SESSION['username']) || !in_array($_SESSION['role'], ['pharmacist', 'admin', 'super_admin'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    $product_id = intval($_POST['product_id']);
    $sold_qty = intval($_POST['quantity']);

    // Get current stock
    $stmt = $conn->prepare("SELECT name, quantity FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        $error = "❌ Product not found.";
    } elseif ($sold_qty > $product['quantity']) {
        $error = "❌ Not enough stock available.";
    } else {
        // Update quantity
        $new_qty = $product['quantity'] - $sold_qty;
        $update = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $product_id);
        $update->execute();

        $success = "✅ {$sold_qty} unit(s) of {$product['name']} sold. Remaining stock: {$new_qty}.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay (Sell) Product</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-container">
    <h2>Sell Product</h2>

    <?php if (isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Select Product:</label><br>
        <select name="product_id" required>
            <option value="">-- Choose Product --</option>
            <?php
            $products = $conn->query("SELECT id, name, quantity FROM products");
            while ($p = $products->fetch_assoc()):
            ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['name']) ?> (Stock: <?= $p['quantity'] ?>)
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Quantity to Sell:</label><br>
        <input type="number" name="quantity" min="1" required><br><br>

        <button type="submit" name="pay">Pay / Sell</button>
    </form>

    <br>
    <a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
