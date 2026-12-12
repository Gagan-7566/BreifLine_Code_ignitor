<?php
/** @var int $totalCount */
/** @var int $publishedCount */
/** @var int $draftCount */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 900px;">

    <h1 class="fw-bold">Admin Dashboard</h1>

    <p class="text-secondary mb-1">
        Welcome, <?= esc(session()->get('admin_name')) ?>!
    </p>
    <p class="text-secondary">Manage your BriefLine articles from here.</p>

    <div class="row g-3 my-3">
        <div class="col-md-4">
            <div class="auth-card p-3">
                <div class="text-secondary small">Total Articles</div>
                <div class="h3 fw-bold mb-0"><?= esc((string) $totalCount) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="auth-card p-3">
                <div class="text-secondary small">Published</div>
                <div class="h3 fw-bold mb-0"><?= esc((string) $publishedCount) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="auth-card p-3">
                <div class="text-secondary small">Drafts</div>
                <div class="h3 fw-bold mb-0"><?= esc((string) $draftCount) ?></div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="<?= site_url('admin/news/create') ?>" class="btn btn-outline-dark rounded me-2">
            Add News
        </a>
        <a href="<?= site_url('admin/news') ?>" class="btn btn-outline-dark rounded me-2">
            Manage News
        </a>
        <a href="<?= site_url('/') ?>" class="btn btn-outline-dark rounded">
            View Website
        </a>
    </div>

</main>
<?= $this->endSection() ?>
