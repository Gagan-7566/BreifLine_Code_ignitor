<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="auth-card shadow-sm p-4">

                <h1 class="h3 fw-bold text-center mb-1">Sign Up</h1>

                <p class="text-center text-secondary mb-4">
                    Create your BriefLine account.
                </p>

                <?= $this->include('partials/flash') ?>

                <form action="<?= site_url('signup') ?>" method="POST">
                    <?= csrf_field() ?>

                    <label class="form-label" for="signup-name">Name</label>
                    <input type="text"
                           id="signup-name"
                           name="name"
                           value="<?= old('name') ?>"
                           class="form-control mb-3"
                           placeholder="Enter your name"
                           required>

                    <label class="form-label" for="signup-email">Email</label>
                    <input type="email"
                           id="signup-email"
                           name="email"
                           value="<?= old('email') ?>"
                           class="form-control mb-3"
                           placeholder="Enter your email"
                           required>

                    <label class="form-label" for="signup-password">Password</label>
                    <input type="password"
                           id="signup-password"
                           name="password"
                           class="form-control mb-3"
                           placeholder="Enter password (min 6 characters)"
                           required>

                    <label class="form-label" for="signup-confirm-password">Confirm Password</label>
                    <input type="password"
                           id="signup-confirm-password"
                           name="confirm_password"
                           class="form-control mb-3"
                           placeholder="Confirm password"
                           required>

                    <button type="submit" class="btn btn-dark rounded-pill px-4 w-100">
                        Sign Up
                    </button>

                </form>

                <p class="mt-3 mb-0 text-center small">
                    Already have an account?
                    <a href="<?= site_url('login') ?>">Login</a>
                </p>

            </div>

        </div>

    </div>

</main>
<?= $this->endSection() ?>
