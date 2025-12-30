<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


include(__DIR__ . "/../config.php");

// Admin protection
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";

// Fetch existing ad
$query = "SELECT * FROM ads WHERE id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$ad = mysqli_fetch_assoc($result);

if (!$ad) {
    die("Ad not found");
}

// Update logic
if (isset($_POST['update'])) {

    $title = trim($_POST['title']);
    $image = $ad['image'];

    // Image upload handling
    if (!empty($_FILES['image']['name'])) {

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newImage = time() . "_" . uniqid() . "." . $ext;

        // Absolute server path
        $uploadPath = __DIR__ . "/../assets/img/" . $newImage;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {

            // Delete old image
            $oldImagePath = __DIR__ . "/../assets/img/" . $ad['image'];
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $newImage;
        }
    }

    $updateQuery = "UPDATE ads SET title = ?, image = ? WHERE id = ?";
    $stmt = mysqli_prepare($connect, $updateQuery);
    mysqli_stmt_bind_param($stmt, "ssi", $title, $image, $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Ad updated successfully ✅";
        $ad['title'] = $title;
        $ad['image'] = $image;
    } else {
        $message = "Update failed ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Ad</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Update Ad</h1>

    <?php if ($message): ?>
        <p style="color:green;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($ad['title']) ?>"
            required
        >

        <p>Current Image:</p>
        <img
            src="../assets/img/<?= htmlspecialchars($ad['image']) ?>"
            width="120"
            alt="Current Ad Image"
        >

        <input type="file" name="image">

        <button type="submit" name="update">Update Ad</button>

    </form>
</main>

</body>
</html>
