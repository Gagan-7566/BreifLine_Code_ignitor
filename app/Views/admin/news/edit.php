<?php
/** @var array<string, mixed> $article */
/** @var list<string> $categories */
/** @var list<string> $statuses */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 820px;">

    <h1 class="fw-bold">Edit News Article</h1>

    <?= $this->include('partials/flash') ?>

    <?= view('admin/news/_form', [
        'action'      => site_url('admin/news/update/' . $article['id']),
        'submitLabel' => 'Update News',
        'cancelUrl'   => site_url('admin/news'),
        'cancelLabel' => 'Back to Manage News',
        'categories'  => $categories,
        'statuses'    => $statuses,
        'article'     => $article,
    ]) ?>

</main>
<?= $this->endSection() ?>
