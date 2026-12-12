<nav class="navbar navbar-light border-bottom py-3">
    <div class="container">
        <a class="navbar-brand fw-bold mb-0" href="<?= site_url('/') ?>">
            BriefLine
        </a>

        <div>
            <a href="<?= site_url('/') ?>" class="text-dark text-decoration-none me-3">Home</a>

            <?php if (session()->has('admin_name')) : ?>
                <a href="<?= site_url('admin') ?>" class="text-dark text-decoration-none me-3">Admin Dashboard</a>
                <a href="<?= site_url('logout') ?>" class="text-dark text-decoration-none">Logout</a>
            <?php elseif (session()->has('user_name')) : ?>
                <a href="<?= site_url('admin/login') ?>" class="text-dark text-decoration-none me-3">Admin Login</a>
                <a href="<?= site_url('logout') ?>" class="text-dark text-decoration-none">Logout</a>
            <?php else : ?>
                <a href="<?= site_url('login') ?>" class="text-dark text-decoration-none me-3">Login</a>
                <a href="<?= site_url('signup') ?>" class="text-dark text-decoration-none me-3">Sign Up</a>
                <a href="<?= site_url('admin/login') ?>" class="text-dark text-decoration-none">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
