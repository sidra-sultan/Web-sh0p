<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include(__DIR__ . "/../config.php");

// Only admin access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add'])){

    $title = mysqli_real_escape_string($connect, $_POST['title']);

    // Image upload
    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];

    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $allowed   = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($image_ext, $allowed)) {
        $message = "Invalid image format!";
    } else {

        // Unique image name
        $new_image = time() . "_" . uniqid() . "." . $image_ext;

        // ✅ EXACT path based on your structure
        $target_dir  = __DIR__ . "/../assets/img/";
        $target_file = $target_dir . $new_image;

        // Safety check
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        if (move_uploaded_file($tmp_name, $target_file)) {

            $query = "INSERT INTO ads (title, image) VALUES (?, ?)";
            $stmt  = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stmt, "ss", $title, $new_image);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Ad added successfully!";
            } else {
                $message = "Database insert failed!";
            }

        } else {
            $message = "Failed to upload image!";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Ad - Admin</title>
<link rel="stylesheet" href="../assets/css/admin_style.css">
</head>
<body>

<?php include("admin_sidebar.php"); ?>

<main class="admin-main">
    <h1>Add Ad</h1>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>
    <form action="" method="POST" enctype="multipart/form-data" class="admin-form">
    <input type="text" name="title" placeholder="Ad Title" required>
    <input type="file" name="image" required>
    <button type="submit" name="add">Add Ad</button>
</form>

</main>

</body>
</html>
