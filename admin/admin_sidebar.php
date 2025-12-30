<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/../config.php");

// Check if user is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h2>Admin Panel</h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="manage_users.php">Users</a></li>
        <li><a href="0rder.php">0rder details</a></li>
        <li><a href="manage_products.php">Products</a></li>
        <li><a href="manage_ads.php">Ads</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</aside>
