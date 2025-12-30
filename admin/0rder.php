<?php
session_start();
include("../config.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$query = "
    SELECT 
        o.id AS order_id,
        u.username,
        u.email,
        p.name AS product_name,
        p.price,
        p.image,
        oi.quantity,
        o.created_at AS order_date
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
";

$result = mysqli_query($connect, $query);

if(!$result){
    die("Database query failed: " . mysqli_error($connect));
}

$orders = [];
while($row = mysqli_fetch_assoc($result)){
    $orders[$row['order_id']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Orders</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>All Orders</h1>

    <?php if(!empty($orders)): ?>
        <?php foreach($orders as $order_id => $items): ?>
            <div class="order-card">
                <div class="order-header">
                    <h3>Order #<?= $order_id ?></h3>
                    <p>Placed on: <?= date("d M Y, H:i", strtotime($items[0]['order_date'])) ?></p>
                </div>
                <p>
                    <strong>User:</strong> <?= htmlspecialchars($items[0]['username']) ?> | 
                    <strong>Email:</strong> <?= htmlspecialchars($items[0]['email']) ?>
                </p>

                <div class="order-items">
                    <?php $order_total = 0; ?>
                    <?php foreach($items as $item): ?>
                        <?php 
                            $subtotal = $item['price'] * $item['quantity']; 
                            $order_total += $subtotal;
                        ?>
                        <div class="order-item">
                            <img src="../assets/img/<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['product_name']) ?>" width="80">
                            <div>
                                <h4><?= htmlspecialchars($item['product_name']) ?></h4>
                                <p>Price: Rs. <?= number_format($item['price']) ?> x <?= $item['quantity'] ?> = Rs. <?= number_format($subtotal) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="order-total">
                    Total: Rs. <?= number_format($order_total) ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No orders placed yet.</p>
    <?php endif; ?>
</main>

</body>
</html>
