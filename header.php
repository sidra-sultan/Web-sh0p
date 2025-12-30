<nav class="navbar"> 
    <div class="logo"><a href="index.php">WebShop</a></div>

    <ul class="nav-list">
        <li><a href="index.php">Home</a></li>
        <li><a href="cart.php">Cart</a></li>
    </ul>

    <div class="search">
        <form action="search.php" method="GET">
            <input type="text" name="query" placeholder="Search products..." required>
            <button type="submit">🔍</button>
        </form>
    </div>

    <div class="auth">
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php
                $user_id = $_SESSION['user_id'];
                $query = "SELECT profile_pic FROM users WHERE id=?";
                $stmt = mysqli_prepare($connect, $query);
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $profile_pic);
                mysqli_stmt_fetch($stmt);
                mysqli_stmt_close($stmt);
            ?>
            <a href="profile.php" class="profile">
                <img src="<?= htmlspecialchars("$profile_pic") ?>" alt="Profile" class="profile-pic">
            </a>
           
        <?php else: ?>
            <a href="login.php"><button class="login-btn">Login</button></a>
            <a href="signup.php"><button class="signup-btn">Signup</button></a>
        <?php endif; ?>
    </div>
</nav>
