<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    public function index()
    {
        $model = model(NewsModel::class);

        $data = [
            'news_list' => $model->getPublishedPaginated(5),
            'pager'     => $model->pager,
            'title'     => 'News Archive',
        ];

        return view('news/index', $data);
    }

    public function show(?string $slug = null)
    {
        if ($slug === null || $slug === '') {
            throw PageNotFoundException::forPageNotFound();
        }

        $model = model(NewsModel::class);
        $news  = $model->getPublishedBySlug($slug);

        if ($news === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('news/view', [
            'news'  => $news,
            'title' => $news['title'],
        ]);
    }
}
