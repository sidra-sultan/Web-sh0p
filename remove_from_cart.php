<?php
session_start();
include("config.php");

/* ===== LOGIN CHECK ===== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* ===== VALID REQUEST CHECK ===== */
if (!isset($_POST['cart_id'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_POST['cart_id']);

/* ===== DELETE ITEM (SECURE: user-specific) ===== */
$query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
mysqli_stmt_execute($stmt);

/* ===== REDIRECT BACK TO CART ===== */
header("Location: cart.php");
exit();
