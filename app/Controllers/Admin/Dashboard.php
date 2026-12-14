<?php

namespace App\Controllers\Admin;

use App\Models\ArticleModel;
use App\Models\ContactMessageModel;
use App\Models\EventModel;
use App\Models\PageModel;
use App\Models\UserModel;

class Dashboard extends BaseAdmin
{
    public function index(): string
    {
        $eventModel    = new EventModel();
        $articleModel  = new ArticleModel();
        $messageModel  = new ContactMessageModel();
        $pageModel     = new PageModel();
        $totalUsers    = (new UserModel())->countAllResults();
        $published     = $eventModel->countPublished();
        $totalEvents   = $eventModel->countAllResults();

        return $this->adminView('admin/dashboard/index', [
            'title'          => 'Dashboard — Apex Admin',
            'publishedEvents' => $published,
            'draftEvents'    => max(0, $totalEvents - $published),
            'totalArticles'  => $articleModel->countAllResults(),
            'publishedArticles' => $articleModel->countPublished(),
            'unreadTotal'    => $messageModel->unreadCount(),
            'totalMessages'  => $messageModel->countAllResults(),
            'totalPages'     => $pageModel->countAllResults(),
            'recentEvents'   => $eventModel->orderBy('created_at', 'DESC')->findAll(4),
            'recentMessages' => $messageModel->orderBy('created_at', 'DESC')->findAll(4),
            'upcomingEvents' => $eventModel->where('start_date >=', date('Y-m-d'))
                ->orderBy('start_date', 'ASC')
                ->findAll(4),
            'totalUsers'     => $totalUsers,
        ]);
    }
}
