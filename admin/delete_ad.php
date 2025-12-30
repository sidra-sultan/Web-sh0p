<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


include(__DIR__ . "/../config.php");

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch the ad first to delete its image
$query = "SELECT image FROM ads WHERE id = ?";
$stmt  = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$ad = mysqli_fetch_assoc($result);

if ($ad) {
    // Delete image file
    $imagePath = __DIR__ . "/../assets/img/" . $ad['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete from database
    $deleteQuery = "DELETE FROM ads WHERE id = ?";
    $stmt = mysqli_prepare($connect, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

// Redirect back to manage_ads page
header("Location: manage_ads.php");
exit();
