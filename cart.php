<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT 
        c.id AS cart_id,
        p.name,
        p.price,
        p.image,
        c.quantity
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
";

$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$total_price = 0;

while($row = mysqli_fetch_assoc($result)){
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart</title>
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<?php include("header.php"); ?>

<main>
<section id="cart">
<h2>Your Cart</h2>

<?php if(!empty($cart_items)): ?>

    <div class="cart-items">
    <?php foreach($cart_items as $item): ?>
        <?php
            $image_path = "assets/img/" . $item['image'];
            if(!file_exists($image_path) || empty($item['image'])){
                $image_path = "assets/img/default-product.png"; // fallback image
            }
        ?>
        <div class="cart-item">
            <img src="<?= htmlspecialchars($image_path) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
            <div class="cart-content">
                <h3><?= htmlspecialchars($item['name']) ?></h3>
                <p>Price: Rs. <?= $item['price'] ?></p>
                <p>Quantity: <?= $item['quantity'] ?></p>
                <p><strong>Subtotal:</strong> Rs. <?= $item['price'] * $item['quantity'] ?></p>

                <form action="remove_from_cart.php" method="POST">
                    <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                    <button type="submit">Remove</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div class="cart-total">
        <h3>Total: Rs. <?= $total_price ?></h3>
        <a href="checkout.php"><button>Proceed to Checkout</button></a>
    </div>

<?php else: ?>
    <p style="text-align:center; font-size:18px; color:#555;">Your cart is empty 🛒</p>
<?php endif; ?>

</section>
</main>

<?php include("footer.php"); ?>
</body>
</html>
