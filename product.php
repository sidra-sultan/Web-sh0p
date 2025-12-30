<section id="products">
<?php
include("config.php");

$query  = "SELECT id, name, price, image, description FROM products ORDER BY id DESC";
$result = mysqli_query($connect, $query);

while($row = mysqli_fetch_assoc($result)):
    $imagePath = "assets/img/" . htmlspecialchars($row['image']);
?>
    <div class="product-card">

        <img 
            src="<?= $imagePath ?>" 
            alt="<?= htmlspecialchars($row['name']) ?>"
        >

        <div class="content">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <h4>Rs. <?= htmlspecialchars($row['price']) ?></h4>
            <p><?= htmlspecialchars($row['description']) ?></p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                <button type="submit">Add to Cart</button>
            </form>
        </div>

    </div>
<?php endwhile; ?>
</section>
