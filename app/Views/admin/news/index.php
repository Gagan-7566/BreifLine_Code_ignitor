<?php
/** @var list<array<string, mixed>> $articles */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="container my-5" style="max-width: 960px;">

    <h1 class="fw-bold">Manage News</h1>
    <p class="text-secondary">View and manage your news articles here.</p>

    <?= $this->include('partials/flash') ?>

    <div class="mb-3">
        <a href="<?= site_url('admin/news/create') ?>" class="btn btn-outline-dark rounded me-2">Add News</a>
        <a href="<?= site_url('admin') ?>" class="btn btn-outline-dark rounded">Dashboard</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($articles !== []) : ?>
                <?php foreach ($articles as $article) : ?>
                    <tr>
                        <td><?= esc((string) $article['id']) ?></td>
                        <td><?= esc($article['title']) ?></td>
                        <td><?= esc($article['category']) ?></td>
                        <td>
                            <span class="badge <?= $article['status'] === 'published' ? 'bg-dark' : 'bg-secondary' ?>">
                                <?= esc(ucfirst($article['status'])) ?>
                            </span>
                        </td>
                        <td><?= esc($article['created_at'] ?? '') ?></td>

                        <td class="text-nowrap">
                            <a href="<?= site_url('admin/news/edit/' . $article['id']) ?>"
                               class="btn btn-sm btn-outline-dark rounded me-1">Edit</a>

                            <a href="<?= site_url('article/' . $article['id']) ?>"
                               class="btn btn-sm btn-outline-dark rounded me-1">View</a>

                            <form action="<?= site_url('admin/news/delete/' . $article['id']) ?>"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this news article?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" class="text-center text-secondary">No news articles found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>
<?= $this->endSection() ?>
