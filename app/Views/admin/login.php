<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="auth-card shadow-sm p-4">

                <h1 class="h3 fw-bold text-center mb-1">Admin Login</h1>

                <p class="text-center text-secondary mb-4">
                    Login to manage BriefLine articles.
                </p>

                <?= $this->include('partials/flash') ?>

                <form action="<?= site_url('admin/login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <label class="form-label" for="admin-email">Email</label>
                    <input type="email"
                           id="admin-email"
                           name="email"
                           value="<?= old('email') ?>"
                           class="form-control mb-3"
                           placeholder="Enter admin email"
                           required>

                    <label class="form-label" for="admin-password">Password</label>
                    <input type="password"
                           id="admin-password"
                           name="password"
                           class="form-control mb-3"
                           placeholder="Enter admin password"
                           required>

                    <button type="submit" class="btn btn-dark rounded-pill px-4 w-100">
                        Login
                    </button>

                </form>

                <p class="text-center mt-3 mb-0 small">
                    <a href="<?= site_url('/') ?>">Back to Home</a>
                </p>

            </div>

        </div>

    </div>

</main>
<?= $this->endSection() ?>
