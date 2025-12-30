<?php
session_start();
include("config.php");

/* ===== CHECK LOGIN ===== */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ===== VALIDATE INPUT ===== */
if(!isset($_POST['product_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = (int) $_POST['product_id'];

/* ===== CHECK IF PRODUCT ALREADY IN CART ===== */
$check = "SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?";
$stmt = mysqli_prepare($connect, $check);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){

    // Already exists → increase quantity
    $row = mysqli_fetch_assoc($result);
    $new_qty = $row['quantity'] + 1;

    $update = "UPDATE cart SET quantity=? WHERE id=?";
    $stmt = mysqli_prepare($connect, $update);
    mysqli_stmt_bind_param($stmt, "ii", $new_qty, $row['id']);
    mysqli_stmt_execute($stmt);

} else {

    // New item → insert
    $insert = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
    $stmt = mysqli_prepare($connect, $insert);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
}

/* ===== SUCCESS MESSAGE ===== */
$_SESSION['cart_success'] = "Item added to cart successfully!";

header("Location: cart.php");
exit();
