<nav class="navbar navbar-light navbar-custom py-3">
    <div class="container">
        <a class="navbar-brand brand-mark mb-0" href="index.php">
            <span class="brand-dot"></span>
            <span>BriefLine</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="nav-link-clean">Home</a>

            <?php if (isset($_SESSION["admin_name"])) { ?>
                <a href="admin.php" class="nav-link-clean">Admin Dashboard</a>
                <a href="logout.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">Logout</a>
            <?php } elseif (isset($_SESSION["user_name"])) { ?>
                <a href="admin_login.php" class="nav-link-clean">Admin Login</a>
                <a href="logout.php" class="btn btn-sm btn-outline-dark rounded-pill px-3">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="nav-link-clean">Login</a>
                <a href="admin_login.php" class="nav-link-clean">Admin Login</a>
                <a href="signup.php" class="btn btn-sm btn-dark rounded-pill px-3">Sign Up</a>
            <?php } ?>
        </div>
    </div>
</nav>
