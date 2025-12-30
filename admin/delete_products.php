<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Correct path to config.php
include(__DIR__ . "/../config.php");

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch the product first to delete its image
$query = "SELECT image FROM products WHERE id = ?";
$stmt  = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if ($product) {
    // Delete the image file
    $imagePath = __DIR__ . "/../assets/img/" . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete from database
    $deleteQuery = "DELETE FROM products WHERE id = ?";
    $stmt = mysqli_prepare($connect, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

// Redirect back to manage_products page
header("Location: manage_products.php");
exit();
