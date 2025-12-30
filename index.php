<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config.php");

if(isset($_SESSION['order_success'])): ?>
<script>
    alert("🎉 Successfully placed your order!");
</script>
<?php unset($_SESSION['order_success']); endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web-Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>

<body>

<?php include("header.php"); ?>

<main>

<!-- HERO SECTION -->
<section id="hero">
    <div class="ads">
        <?php
        $adsQuery  = "SELECT title, image FROM ads ORDER BY id DESC";
        $adsResult = mysqli_query($connect, $adsQuery);

        if ($adsResult && mysqli_num_rows($adsResult) > 0) {
            $first = true;

            while ($ad = mysqli_fetch_assoc($adsResult)):
        ?>
                <img 
                    src="assets/img/<?= htmlspecialchars($ad['image']) ?>"
                    class="ad-slide <?= $first ? 'active' : '' ?>"
                    alt="<?= htmlspecialchars($ad['title']) ?>"
                >
        <?php
                $first = false;
            endwhile;
        }
        ?>
    </div>
</section>

<?php include("product.php"); ?>

</main>

<?php include("footer.php"); ?>

</body>
</html>
