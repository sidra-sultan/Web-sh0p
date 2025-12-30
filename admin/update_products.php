<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Correct path to config.php
include(__DIR__ . "/../config.php");

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = "";

// Fetch existing product
$query = "SELECT * FROM products WHERE id=?";
$stmt  = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found!");
}

if (isset($_POST['update'])) {
    $name        = mysqli_real_escape_string($connect, trim($_POST['name']));
    $price       = (float)$_POST['price'];
    $description = mysqli_real_escape_string($connect, trim($_POST['description']));
    $image       = $product['image']; // keep existing by default

    // Image update
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $new_image_name = time() . "_" . uniqid() . "." . $ext;
            $uploadPath    = __DIR__ . "/../assets/img/" . $new_image_name;

            // Create folder if not exists
            if (!is_dir(__DIR__ . "/../assets/img/")) {
                mkdir(__DIR__ . "/../assets/img/", 0755, true);
            }

            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Delete old image
                $old_image = __DIR__ . "/../assets/img/" . $product['image'];
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
                $image = $new_image_name;
            } else {
                $message = "Failed to upload new image!";
            }
        } else {
            $message = "Only JPG, JPEG, PNG, WEBP images allowed!";
        }
    }

    if (empty($message)) {
        $updateQuery = "UPDATE products SET name=?, price=?, image=?, description=? WHERE id=?";
        $stmt = mysqli_prepare($connect, $updateQuery);
        mysqli_stmt_bind_param($stmt, "sissi", $name, $price, $image, $description, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Product updated successfully ✅";
            $product = ['name'=>$name, 'price'=>$price, 'image'=>$image, 'description'=>$description];
        } else {
            $message = "Database update failed ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Product - Admin</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Update Product</h1>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="admin-form">
        <input type="text" name="name" placeholder="Product Name" value="<?= htmlspecialchars($product['name']) ?>" required>
        <input type="number" step="0.01" name="price" placeholder="Price" value="<?= htmlspecialchars($product['price']) ?>" required>
        <img src="../assets/img/<?= htmlspecialchars($product['image']) ?>" width="100" alt="Current Image">
        <input type="file" name="image" accept="image/*">
        <textarea name="description" placeholder="Description" required><?= htmlspecialchars($product['description']) ?></textarea>
        <button type="submit" name="update">Update Product</button>
    </form>
</main>

</body>
</html>
