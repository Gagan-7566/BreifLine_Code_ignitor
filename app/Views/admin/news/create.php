<?php
/** @var list<string> $categories */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 820px;">

    <h1 class="fw-bold">Add News Article</h1>
    <p class="text-secondary">Enter the details of your news article.</p>

    <?= $this->include('partials/flash') ?>

    <?= view('admin/news/_form', [
        'action'      => site_url('admin/news/store'),
        'submitLabel' => 'Save as Draft',
        'cancelUrl'   => site_url('admin'),
        'cancelLabel' => 'Back to Dashboard',
        'categories'  => $categories,
    ]) ?>

</main>
<?= $this->endSection() ?>
