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

$message = "";

if (isset($_POST['add'])) {
    $name        = mysqli_real_escape_string($connect, trim($_POST['name']));
    $price       = (float)$_POST['price'];
    $description = mysqli_real_escape_string($connect, trim($_POST['description']));
    $image_name  = "";

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $image_name = time() . "_" . uniqid() . "." . $ext;

            // ✅ Absolute server path
            $uploadPath = __DIR__ . "/../assets/img/" . $image_name;

            // Create folder if it doesn't exist
            if (!is_dir(__DIR__ . "/../assets/img/")) {
                mkdir(__DIR__ . "/../assets/img/", 0755, true);
            }

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $message = "Image upload failed!";
            }
        } else {
            $message = "Only JPG, JPEG, PNG, WEBP images allowed!";
        }
    } else {
        $message = "Please select an image!";
    }

    if (empty($message)) {
        $query = "INSERT INTO products (name, price, image, description) VALUES (?, ?, ?, ?)";
        $stmt  = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "siss", $name, $price, $image_name, $description);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Product added successfully ✅";
        } else {
            $message = "Database insert failed ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Admin</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Add Product</h1>
    <?php if ($message): ?>
        <p style="color:green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="file" name="image" accept="image/*" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <button type="submit" name="add">Add Product</button>
    </form>
</main>

</body>
</html>
