<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Displays a single news article page.
 */
class Article extends BaseController
{
    public function show(int $id): string
    {
        $newsModel = new NewsModel();
        $article   = $newsModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if ($article['status'] !== 'published' && ! session()->has('admin_name')) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        return view('article/show', [
            'title'   => 'BriefLine - ' . $article['title'],
            'article' => $article,
        ]);
    }
}
