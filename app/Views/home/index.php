<?php

use App\Models\NewsModel;

/** @var list<array<string, mixed>> $articles */
/** @var bool $dbUnavailable */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 900px;">

    <?php if (session()->has('user_name')) : ?>
        <p class="text-secondary mb-3">Welcome, <?= esc(session()->get('user_name')) ?></p>
    <?php elseif (session()->has('admin_name')) : ?>
        <p class="text-secondary mb-3">Welcome, <?= esc(session()->get('admin_name')) ?></p>
    <?php endif; ?>

    <div class="mb-4">
        <h1 class="fw-bold mb-1">Science &amp; Space</h1>
        <p class="text-secondary mb-0">
            Clear updates on space discovery and clean energy.
        </p>
    </div>

    <?php if ($articles !== []) : ?>
        <?php foreach ($articles as $article) : ?>
            <?php $imagePath = NewsModel::resolveImagePath($article['image'] ?? null); ?>
            <div class="story-row mb-4">
                <div class="row g-0 align-items-center">
                    <?php if ($imagePath !== null) : ?>
                        <div class="col-md-4">
                            <img src="<?= base_url($imagePath) ?>"
                                 class="story-row-img"
                                 alt="<?= esc($article['title']) ?>">
                        </div>
                    <?php endif; ?>

                    <div class="<?= $imagePath !== null ? 'col-md-8' : 'col-12' ?>">
                        <div class="p-4">
                            <div class="text-secondary small mb-1">
                                <?= esc($article['category']) ?>
                                <?php if (! empty($article['created_at'])) : ?>
                                    &middot; <?= esc($article['created_at']) ?>
                                <?php endif; ?>
                            </div>
                            <h2 class="h5 fw-bold mb-2">
                                <a href="<?= site_url('article/' . $article['id']) ?>"
                                   class="text-dark text-decoration-none">
                                    <?= esc($article['title']) ?>
                                </a>
                            </h2>
                            <p class="text-secondary mb-3">
                                <?= esc($article['description']) ?>
                            </p>
                            <a href="<?= site_url('article/' . $article['id']) ?>"
                               class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                Read Article
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <!-- Default featured stories when no published DB articles exist yet -->
        <div class="story-row mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-md-4">
                    <img src="<?= base_url('images/space_observatory.jpg') ?>"
                         class="story-row-img"
                         alt="Astronomical Observatory Under Night Sky">
                </div>

                <div class="col-md-8">
                    <div class="p-4">
                        <h2 class="h5 fw-bold mb-2">
                            New Telescopes Capture Clearer Deep-Space Views
                        </h2>
                        <p class="text-secondary mb-0">
                            Modern observatories combine sharper sensors and radio
                            dishes to study distant stars and galaxies, helping
                            astronomers map cosmic light with greater detail.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="story-row">
            <div class="row g-0 align-items-center">
                <div class="col-md-4">
                    <img src="<?= base_url('images/clean_wind_energy.jpg') ?>"
                         class="story-row-img"
                         alt="Wind Turbine Against Clear Blue Sky">
                </div>

                <div class="col-md-8">
                    <div class="p-4">
                        <h2 class="h5 fw-bold mb-2">
                            Clean Wind Power Expands Across Regional Grids
                        </h2>
                        <p class="text-secondary mb-0">
                            Taller wind turbines and smarter grid storage are
                            delivering steadier renewable electricity, cutting
                            emissions while powering homes and local communities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</main>
<?= $this->endSection() ?>
