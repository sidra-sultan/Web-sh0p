<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/../config.php");

// Admin check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all products
$query  = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Database error: " . mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products - Admin</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Manage Products</h1>
    <a href="add_product.php"><button class="add-btn">Add Product</button></a>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>Rs. <?= htmlspecialchars($product['price']) ?></td>
                        <td>
                            <img 
                                src="../assets/img/<?= htmlspecialchars($product['image']) ?>" 
                                alt="<?= htmlspecialchars($product['name']) ?>" 
                                width="60" 
                                loading="lazy"
                            >
                        </td>
                        <td>
                            <a href="update_products.php?id=<?= $product['id'] ?>"><button>Edit</button></a>
                            <a href="delete_products.php?id=<?= $product['id'] ?>" onclick="return confirm('Are you sure you want to delete this product?');">
                                <button class="danger">Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No products found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>
