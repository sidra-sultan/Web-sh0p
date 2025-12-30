<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ================= FETCH USER ================= */
$query = "SELECT username, email, profile_pic FROM users WHERE id=?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $username, $email, $profile_pic);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

/* ================= UPDATE PROFILE ================= */
if (isset($_POST['update'])) {

    $new_username = trim($_POST['username']);
    $new_username = mysqli_real_escape_string($connect, $new_username);
    $new_pic = $profile_pic;

    if (!empty($_FILES['profile_pic']['name'])) {

        $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed)) {

            $filename = time() . "_" . uniqid() . "." . $ext;

            // ✅ absolute path for upload
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/web-shop/assets/img/";
            $uploadPath = $uploadDir . $filename;

            // ✅ relative path saved in DB
            $new_pic = "assets/img/" . $filename;

            if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadPath)) {
                $message = "Image upload failed!";
            }

        } else {
            $message = "Only JPG, PNG, WEBP images allowed!";
        }
    }

    if (empty($message)) {
        $update = "UPDATE users SET username=?, profile_pic=? WHERE id=?";
        $stmt = mysqli_prepare($connect, $update);
        mysqli_stmt_bind_param($stmt, "ssi", $new_username, $new_pic, $user_id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['username'] = $new_username;
            header("Location: profile.php");
            exit();
        } else {
            $message = "Update failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.edit-fields{display:none;}
</style>

<script>
function enableEdit(){
    document.getElementById("viewBox").style.display = "none";
    document.getElementById("editBox").style.display = "block";
}
</script>
</head>

<body>

<?php include("header.php"); ?>

<section class="profile-section">
<h2>My Profile</h2>

<?php if($message) echo "<p style='color:red'>$message</p>"; ?>

<!-- ================= VIEW MODE ================= -->
<div class="profile-card" id="viewBox">
    <img 
        src="<?= htmlspecialchars("$profile_pic") ?>" 
        class="profile-pic-large"
    >
    <h3><?= htmlspecialchars("$username") ?></h3>
    <p>Email: <?= htmlspecialchars("$email") ?></p>

    <button onclick="enableEdit()">Edit Profile</button>
    <a href="logout.php"><button>Logout</button></a>
</div>

<!-- ================= EDIT MODE ================= -->
<div class="profile-card edit-fields" id="editBox">
<form method="POST" enctype="multipart/form-data">

    <img 
        src="<?= htmlspecialchars("$profile_pic") ?>" 
        class="profile-pic-large"
    >

    <input type="file" name="profile_pic" accept="image/*">

    <input type="text" name="username" value="<?= htmlspecialchars("$username") ?>" required>

    <button type="submit" name="update">Save Changes</button>
</form>
</div>

</section>

<?php include("footer.php"); ?>
</body>
</html>
