<?php
session_start();
include("config.php");

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_POST['place_order'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$address = mysqli_real_escape_string($connect, $_POST['address']);
$phone = mysqli_real_escape_string($connect, $_POST['phone']);
$payment = mysqli_real_escape_string($connect, $_POST['payment_method']);

/* ================= GET CART ITEMS ================= */
$query = "
    SELECT p.id, p.price, c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
$cart_items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

if ($total <= 0) {
    header("Location: cart.php");
    exit();
}

/* ================= INSERT ORDER ================= */
$orderQuery = "
    INSERT INTO orders (user_id, total, address, phone, payment_method)
    VALUES (?, ?, ?, ?, ?)
";
$stmt = mysqli_prepare($connect, $orderQuery);
mysqli_stmt_bind_param($stmt, "idsss", $user_id, $total, $address, $phone, $payment);
mysqli_stmt_execute($stmt);

$order_id = mysqli_insert_id($connect);

/* ================= INSERT ORDER ITEMS ================= */
$itemQuery = "
    INSERT INTO order_items (order_id, product_id, price, quantity)
    VALUES (?, ?, ?, ?)
";
$itemStmt = mysqli_prepare($connect, $itemQuery);

foreach ($cart_items as $item) {
    mysqli_stmt_bind_param(
        $itemStmt,
        "iidi",
        $order_id,
        $item['id'],
        $item['price'],
        $item['quantity']
    );
    mysqli_stmt_execute($itemStmt);
}

/* ================= CLEAR CART ================= */
$clearCart = "DELETE FROM cart WHERE user_id = ?";
$stmt = mysqli_prepare($connect, $clearCart);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

/* ================= SUCCESS + REDIRECT ================= */
$_SESSION['order_success'] = "Order placed successfully 🎉";
header("Location: index.php");
exit();
