<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="auth-card shadow-sm p-4">

                <h1 class="h3 fw-bold text-center mb-1">Login</h1>

                <p class="text-center text-secondary mb-4">
                    Login to your BriefLine account.
                </p>

                <?= $this->include('partials/flash') ?>

                <form action="<?= site_url('login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <label class="form-label" for="login-email">Email</label>
                    <input type="email"
                           id="login-email"
                           name="email"
                           value="<?= old('email') ?>"
                           class="form-control mb-3"
                           placeholder="Enter your email"
                           required>

                    <label class="form-label" for="login-password">Password</label>
                    <input type="password"
                           id="login-password"
                           name="password"
                           class="form-control mb-3"
                           placeholder="Enter your password"
                           required>

                    <button type="submit" class="btn btn-dark rounded-pill px-4 w-100">
                        Login
                    </button>

                </form>

                <p class="mt-3 mb-1 text-center small">
                    Don't have an account?
                    <a href="<?= site_url('signup') ?>">Sign Up</a>
                </p>

                <p class="text-center mb-0 small">
                    Are you an admin?
                    <a href="<?= site_url('admin/login') ?>">Admin Login</a>
                </p>

            </div>

        </div>

    </div>

</main>
<?= $this->endSection() ?>
