<?php

namespace App\Controllers;

use App\Models\NewsModel;
use Throwable;

/**
 * Displays the BriefLine public homepage with published articles.
 */
class Home extends BaseController
{
    public function index(): string
    {
        $articles = [];
        $dbUnavailable = false;

        try {
            $newsModel = new NewsModel();
            $articles  = $newsModel->getPublished();
        } catch (Throwable $e) {
            log_message('warning', 'Unable to load published articles on home page: ' . $e->getMessage());
            $dbUnavailable = true;
        }

        return view('home/index', [
            'title'         => 'BriefLine',
            'articles'      => $articles,
            'dbUnavailable' => $dbUnavailable,
        ]);
    }
}
