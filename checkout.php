<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===== GET CART ITEMS & TOTAL ===== */
$query = "
    SELECT c.quantity, p.name, p.price, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$total = 0;
while($row = mysqli_fetch_assoc($result)){
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

if($total <= 0){
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* ===== RESET & BASE ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
  background: #f5f5f5;
  color: #222;
  min-height: 100vh;
}

/* ===== CHECKOUT PAGE WRAPPER ===== */
.checkout-page {
  padding: 40px 15px;
  display: flex;
  justify-content: center;
}

/* ===== CONTAINER ===== */
.checkout-container {
  display: flex;
  flex-wrap: wrap;
  max-width: 1000px;
  gap: 30px;
  width: 100%;
  justify-content: center;
}

/* ===== CHECKOUT FORM ===== */
.checkout-form {
  flex: 1 1 400px;
  background: #fff;
  padding: 35px 25px;
  border-radius: 12px;
  box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

.checkout-form h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 24px;
  color: #333;
}

.checkout-form label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #555;
}

.checkout-form input,
.checkout-form textarea,
.checkout-form select {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 15px;
}

.checkout-form input:focus,
.checkout-form textarea:focus,
.checkout-form select:focus {
  border-color: #667eea;
  box-shadow: 0 0 8px rgba(102,126,234,0.2);
  outline: none;
}

.checkout-form button {
  width: 100%;
  padding: 14px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  font-size: 16px;
  font-weight: 600;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.checkout-form button:hover {
  background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
  transform: scale(1.03);
}

/* ===== ORDER SUMMARY ===== */
.order-summary {
  flex: 0.8 1 300px;
  background: #fff;
  padding: 30px 20px;
  border-radius: 12px;
  box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}

.order-summary h3 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 20px;
  font-weight: 600;
}

.order-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #eee;
}

.order-item img {
  width: 35px;
  height: 35px;
  border-radius: 6px;
  object-fit: cover;
}

.order-item-details p {
  margin: 0;
  font-size: 14px;
}

.order-item-details p:first-child {
  font-weight: 500;
  color: #333;
}

.order-total {
  margin-top: 20px;
  text-align: right;
  font-weight: 700;
  font-size: 18px;
  color: #222;
  padding-top: 15px;
  border-top: 2px solid #667eea;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .checkout-container {
    flex-direction: column;
    gap: 20px;
    align-items: center;
  }
  .checkout-form, .order-summary {
    width: 100%;
  }
}
</style>

</head>
<body>
   <?php
include("header.php");
?>

<div class="checkout-page">

  <div class="checkout-container">

    <!-- CHECKOUT FORM -->
    <form class="checkout-form" action="place_order.php" method="POST">
      <h2>Checkout</h2>
      <label>Delivery Address</label>
      <textarea name="address" placeholder="Enter full address" required></textarea>
      <label>Phone Number</label>
      <input type="tel" name="phone" placeholder="03xxxxxxxxx" required>
      <label>Payment Method</label>
      <select name="payment_method" required>
        <option value="">Select Payment</option>
        <option value="Cash on Delivery">Cash on Delivery</option>
        <option value="JazzCash">JazzCash</option>
        <option value="EasyPaisa">EasyPaisa</option>
      </select>
      <h3>Total Amount: Rs. <?= number_format($total) ?></h3>
      <button type="submit" name="place_order">Place Order</button>
    </form>

    <!-- ORDER SUMMARY -->
    <div class="order-summary">
      <h3>Order Summary</h3>
      <?php foreach($cart_items as $item): ?>
      <div class="order-item">
        <img src="assets/img/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
        <div class="order-item-details">
          <p><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></p>
          <p>Rs. <?= number_format($item['subtotal']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="order-total">Total: Rs. <?= number_format($total) ?></div>
    </div>

  </div>

</div>

<?php
include("footer.php");
?>

</body>
</html>
