<?php

use App\Models\NewsModel;

/** @var array<string, mixed> $article */
$imagePath = NewsModel::resolveImagePath($article['image'] ?? null);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 900px;">

    <div class="auth-card shadow-sm p-4 p-md-5">

        <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 mb-4">
            Back to Home
        </a>

        <h1 class="fw-bold"><?= esc($article['title']) ?></h1>

        <p class="text-muted">
            <?= esc($article['category']) ?>
            <?php if (! empty($article['created_at'])) : ?>
                | <?= esc($article['created_at']) ?>
            <?php endif; ?>
        </p>

        <?php if ($imagePath !== null) : ?>
            <img src="<?= base_url($imagePath) ?>"
                 alt="<?= esc($article['title']) ?>"
                 class="img-fluid rounded mb-4 w-100"
                 style="max-height: 380px; object-fit: cover;">
        <?php endif; ?>

        <p class="lead">
            <?= esc($article['description']) ?>
        </p>

        <hr>

        <p class="mb-0"><?= nl2br(esc($article['content'])) ?></p>

    </div>

</main>
<?= $this->endSection() ?>
