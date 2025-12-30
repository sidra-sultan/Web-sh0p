<?php
session_start();
include("config.php");

$message = "";

if(isset($_POST['signup'])){
    $username = trim(mysqli_real_escape_string($connect, $_POST['username']));
    $email    = trim(mysqli_real_escape_string($connect, $_POST['email']));
    $password = trim($_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Always set role as 'user'
    $role = 'user';

    // Check if email already exists
    $check = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connect, $check);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if(mysqli_stmt_num_rows($stmt) > 0){
        echo "<script>alert('You already have an account with this email!');</script>";
    } else {
        // Insert new user
        $insert = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connect, $insert);
        mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $role);
        if(mysqli_stmt_execute($stmt)){
            $_SESSION['user_id'] = mysqli_insert_id($connect);
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            echo "<script>alert('Signup successful! Welcome, $username');window.location='index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error! Try again.');</script>";
        }
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup - WebShop</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main>
<section class="auth-section">
    <h2>Signup</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup">Signup</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</section>
</main>

</body>
</html>
