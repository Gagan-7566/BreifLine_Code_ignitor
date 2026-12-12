<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Admin controller for creating, listing, editing, and deleting news articles.
 */
class News extends BaseController
{
    private const ALLOWED_IMAGE_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_IMAGE_BYTES = 5 * 1024 * 1024;

    public function index(): string
    {
        $newsModel = new NewsModel();

        return view('admin/news/index', [
            'title'    => 'BriefLine - Manage News',
            'articles' => $newsModel->getAllOrdered(),
        ]);
    }

    public function create(): string
    {
        return view('admin/news/create', [
            'title'      => 'BriefLine - Add News',
            'categories' => NewsModel::CATEGORIES,
        ]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->articleRules(false))) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload();
        if ($upload['error'] !== null) {
            return redirect()->back()
                ->withInput()
                ->with('error', $upload['error']);
        }

        $data           = $this->extractArticleData();
        $data['image']  = $upload['filename'] ?? '';
        $data['status'] = 'draft';

        $newsModel = new NewsModel();
        if (! $newsModel->insert($data)) {
            $this->deleteUploadedImage($data['image']);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to save the article.');
        }

        return redirect()->to('/admin/news')
            ->with('success', 'News article saved as draft successfully!');
    }

    public function edit(int $id): string
    {
        $article = $this->findArticleOrFail($id);

        return view('admin/news/edit', [
            'title'      => 'BriefLine - Edit News',
            'article'    => $article,
            'categories' => NewsModel::CATEGORIES,
            'statuses'   => NewsModel::STATUSES,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $article = $this->findArticleOrFail($id);

        if (! $this->validate($this->articleRules(true))) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $upload = $this->handleImageUpload();
        if ($upload['error'] !== null) {
            return redirect()->back()
                ->withInput()
                ->with('error', $upload['error']);
        }

        $data           = $this->extractArticleData();
        $status         = (string) $this->request->getPost('status');
        $data['status'] = in_array($status, NewsModel::STATUSES, true) ? $status : 'draft';

        if ($upload['filename'] !== null) {
            $data['image'] = $upload['filename'];
        }

        $newsModel = new NewsModel();
        if (! $newsModel->update($id, $data)) {
            if ($upload['filename'] !== null) {
                $this->deleteUploadedImage($upload['filename']);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to update the article.');
        }

        if ($upload['filename'] !== null) {
            $this->deleteUploadedImage($article['image'] ?? null);
        }

        return redirect()->to('/admin/news/edit/' . $id)
            ->with('success', 'News article updated successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $newsModel = new NewsModel();
        $article   = $newsModel->find($id);

        if ($article && $newsModel->delete($id)) {
            $this->deleteUploadedImage($article['image'] ?? null);

            return redirect()->to('/admin/news')
                ->with('success', 'News article deleted.');
        }

        return redirect()->to('/admin/news')
            ->with('error', 'News article not found.');
    }

    /**
     * Find an article by ID or throw a 404 page not found exception.
     *
     * @return array<string, mixed>
     */
    private function findArticleOrFail(int $id): array
    {
        $newsModel = new NewsModel();
        $article   = $newsModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('News article not found.');
        }

        return $article;
    }

    /**
     * Validation rules shared between create and update actions.
     *
     * @return array<string, string>
     */
    private function articleRules(bool $includeStatus): array
    {
        $categories = implode(',', NewsModel::CATEGORIES);

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[5]',
            'category'    => "required|in_list[{$categories}]",
            'content'     => 'required|min_length[10]',
        ];

        if ($includeStatus) {
            $statuses        = implode(',', NewsModel::STATUSES);
            $rules['status'] = "required|in_list[{$statuses}]";
        }

        return $rules;
    }

    /**
     * Extract trimmed article text fields from the request.
     *
     * @return array<string, string>
     */
    private function extractArticleData(): array
    {
        return [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'content'     => trim((string) $this->request->getPost('content')),
            'category'    => trim((string) $this->request->getPost('category')),
        ];
    }

    /**
     * Validate and store an optional uploaded article image.
     *
     * @return array{filename: ?string, error: ?string}
     */
    private function handleImageUpload(): array
    {
        $file = $this->request->getFile('image');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null, 'error' => null];
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return ['filename' => null, 'error' => 'Image upload failed.'];
        }

        if ($file->getSize() > self::MAX_IMAGE_BYTES) {
            return ['filename' => null, 'error' => 'Image size must be less than 5 MB.'];
        }

        $imageInfo = @getimagesize($file->getTempName());
        if ($imageInfo === false) {
            return ['filename' => null, 'error' => 'Please select a valid image.'];
        }

        $mimeType = $imageInfo['mime'] ?? '';
        if (! isset(self::ALLOWED_IMAGE_MIME_TYPES[$mimeType])) {
            return ['filename' => null, 'error' => 'Only JPG, PNG and WEBP images are allowed.'];
        }

        $uploadDir = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $imageName = uniqid('news_', true) . '.' . self::ALLOWED_IMAGE_MIME_TYPES[$mimeType];
        if (! $file->move($uploadDir, $imageName)) {
            return ['filename' => null, 'error' => 'Unable to upload the image.'];
        }

        return ['filename' => $imageName, 'error' => null];
    }

    /**
     * Remove a previously uploaded image file inside public/uploads/.
     */
    private function deleteUploadedImage(?string $image): void
    {
        $image = trim((string) $image);
        if ($image === '' || strpos($image, 'images/') === 0) {
            return;
        }

        $basename = basename($image);
        $path     = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $basename;

        if (is_file($path)) {
            unlink($path);
        }
    }
}
