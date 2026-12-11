<nav class="navbar navbar-light border-bottom py-3">
    <div class="container">
        <a class="navbar-brand fw-bold mb-0" href="index.php">
            BriefLine
        </a>

        <div>
            <a href="index.php" class="text-dark text-decoration-none me-3">Home</a>

            <?php if (isset($_SESSION["admin_name"])) { ?>
                <a href="admin.php" class="text-dark text-decoration-none me-3">Admin Dashboard</a>
                <a href="logout.php" class="text-dark text-decoration-none">Logout</a>
            <?php } elseif (isset($_SESSION["user_name"])) { ?>
                <a href="admin_login.php" class="text-dark text-decoration-none me-3">Admin Login</a>
                <a href="logout.php" class="text-dark text-decoration-none">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="text-dark text-decoration-none me-3">Login</a>
                <a href="signup.php" class="text-dark text-decoration-none me-3">Sign Up</a>
                <a href="admin_login.php" class="text-dark text-decoration-none">Admin Login</a>
            <?php } ?>
        </div>
    </div>
</nav>
