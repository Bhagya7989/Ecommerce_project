<?php
include '../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch current product
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Product not found.");
    }

    // Update product on form submit
    if (isset($_POST['update'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $description = $_POST['description'];

        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=? WHERE id=?");
        $stmt->execute([$name, $price, $description, $id]);

        header("Location: dashboard.php");
        exit();
    }
}
?>

<h2>Edit Product</h2>
<form method="POST">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br>

    <label>Price</label>
    <input type="number" name="price" step="0.01" value="<?= $product['price']; ?>" required><br>

    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($product['description']); ?></textarea><br>

    <button type="submit" name="update">Update</button>
</form>
