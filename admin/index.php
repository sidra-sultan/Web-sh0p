<?php
session_start();

//  Include config.php from root folder
include_once("../config.php");

//  Stop execution if DB connection fails
if (!isset($connect) || !$connect) {
    die("Database connection failed. Check config.php");
}

//  Check if admin session exists
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

//  Fetch stats safely
$user_result = mysqli_query($connect, "SELECT COUNT(*) as total FROM users");
$user_count = ($user_result) ? mysqli_fetch_assoc($user_result)['total'] : 0;

$prod_result = mysqli_query($connect, "SELECT COUNT(*) as total FROM products");
$product_count = ($prod_result) ? mysqli_fetch_assoc($prod_result)['total'] : 0;

$ads_result = mysqli_query($connect, "SELECT COUNT(*) as total FROM ads");
$ads_count = ($ads_result) ? mysqli_fetch_assoc($ads_result)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Dashboard</h1>
    <div class="admin-stats">
        <div class="stat-card">
            <h3>Total Users</h3>
            <p><?= $user_count ?></p>
            <a href="manage_users.php"><button>View Users</button></a>
        </div>
        <div class="stat-card">
            <h3>Total Products</h3>
            <p><?= $product_count ?></p>
            <a href="manage_products.php"><button>Manage Products</button></a>
        </div>
        <div class="stat-card">
            <h3>Total Ads</h3>
            <p><?= $ads_count ?></p>
            <a href="manage_ads.php"><button>Manage Ads</button></a>
        </div>
    </div>
</main>

</body>
</html>
