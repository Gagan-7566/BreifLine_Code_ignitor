<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NewsModel;

/**
 * Admin dashboard overview controller.
 */
class Dashboard extends BaseController
{
    public function index(): string
    {
        $newsModel = new NewsModel();

        return view('admin/dashboard', [
            'title'          => 'BriefLine - Admin Dashboard',
            'totalCount'     => $newsModel->countAllResults(),
            'publishedCount' => $newsModel->where('status', 'published')->countAllResults(),
            'draftCount'     => $newsModel->where('status', 'draft')->countAllResults(),
        ]);
    }
}
