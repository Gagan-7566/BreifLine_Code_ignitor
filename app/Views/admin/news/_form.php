<?php

use App\Models\NewsModel;

/** @var string $action */
/** @var string $submitLabel */
/** @var string $cancelUrl */
/** @var string $cancelLabel */
/** @var list<string> $categories */
/** @var array<string, mixed>|null $article */
/** @var list<string>|null $statuses */

$article         = $article ?? [];
$currentTitle    = old('title', $article['title'] ?? '');
$currentDesc     = old('description', $article['description'] ?? '');
$currentCategory = old('category', $article['category'] ?? '');
$currentContent  = old('content', $article['content'] ?? '');
$currentStatus   = old('status', $article['status'] ?? 'draft');
$currentImage    = NewsModel::resolveImagePath($article['image'] ?? null);
?>
<form action="<?= esc($action) ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <label class="form-label" for="news-title">News Title</label>
    <input type="text"
           id="news-title"
           name="title"
           value="<?= esc($currentTitle) ?>"
           class="form-control mb-3"
           placeholder="Enter news title"
           required>

    <label class="form-label" for="news-description">Short Description</label>
    <textarea id="news-description"
              name="description"
              class="form-control mb-3"
              placeholder="Enter a short description"
              rows="3"
              required><?= esc($currentDesc) ?></textarea>

    <label class="form-label" for="news-category">Category</label>
    <select id="news-category" name="category" class="form-select mb-3" required>
        <option value="">Select Category</option>
        <?php foreach ($categories as $category) : ?>
            <option value="<?= esc($category) ?>" <?= $currentCategory === $category ? 'selected' : '' ?>>
                <?= esc($category) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label class="form-label" for="news-image">News Image</label>
    <?php if ($currentImage !== null) : ?>
        <div class="mb-2">
            <img src="<?= base_url($currentImage) ?>"
                 alt="Current article image"
                 class="rounded border"
                 style="max-height: 120px;">
        </div>
    <?php endif; ?>
    <input type="file"
           id="news-image"
           name="image"
           class="form-control mb-2"
           accept=".jpg,.jpeg,.png,.webp">
    <p class="text-secondary small mb-3">
        Optional. Allowed formats: JPG, PNG and WEBP. Maximum size: 5 MB.
    </p>

    <label class="form-label" for="news-content">Full Article</label>
    <textarea id="news-content"
              name="content"
              class="form-control mb-3"
              placeholder="Write the full article here"
              rows="8"
              required><?= esc($currentContent) ?></textarea>

    <?php if (! empty($statuses)) : ?>
        <label class="form-label" for="news-status">Status</label>
        <select id="news-status" name="status" class="form-select mb-4">
            <?php foreach ($statuses as $status) : ?>
                <option value="<?= esc($status) ?>" <?= $currentStatus === $status ? 'selected' : '' ?>>
                    <?= esc(ucfirst($status)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php endif; ?>

    <button type="submit" class="btn btn-outline-dark rounded me-2">
        <?= esc($submitLabel) ?>
    </button>

    <a href="<?= esc($cancelUrl) ?>" class="btn btn-outline-dark rounded">
        <?= esc($cancelLabel) ?>
    </a>
</form>
