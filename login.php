<?php
session_start();
include("config.php");

$message = "";

if(isset($_POST['login'])){
    $email = trim(mysqli_real_escape_string($connect, $_POST['email']));
    $password = trim($_POST['password']);

    // Check if email exists
    $query = "SELECT id, username, password, role FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connect, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if(mysqli_stmt_num_rows($stmt) > 0){
        mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role);
        mysqli_stmt_fetch($stmt);

        if($hashed_password && password_verify($password, $hashed_password)){
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            if($role === 'admin'){
                $_SESSION['admin'] = true;
                header("Location: admin/index.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $message = "Invalid email or password!";
        }
    } else {
        $message = "Invalid email or password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - WebShop</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main>
<section class="auth-section">
    <h2>Login</h2>
    <?php if($message) echo "<p style='color:red;'>$message</p>"; ?>
    <form action="" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="signup.php">Signup here</a></p>
</section>
</main>

</body>
</html>
