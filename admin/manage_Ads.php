<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/../config.php");

// Only admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all ads
$query  = "SELECT id, title, image FROM ads ORDER BY id DESC";
$result = mysqli_query($connect, $query);

if (!$result) {
    die("Database error: " . mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Ads - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Manage Ads</h1>

    <a href="add_ad.php">
        <button class="add-btn">Add Ad</button>
    </a>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($ad = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $ad['id'] ?></td>

                    <td><?= htmlspecialchars($ad['title']) ?></td>

                    <td>
                        <img
                            src="../assets/img/<?= htmlspecialchars($ad['image']) ?>"
                            alt="<?= htmlspecialchars($ad['title']) ?>"
                            width="70"
                            loading="lazy"
                        >
                    </td>

                    <td>
                        <a href="update_ad.php?id=<?= $ad['id'] ?>">
                            <button>Edit</button>
                        </a>

                        <a href="delete_ad.php?id=<?= $ad['id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this ad?');">
                            <button class="danger">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align:center;">No ads found</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</main>

</body>
</html>
