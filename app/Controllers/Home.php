<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\EventModel;

class Home extends BaseController
{
    public function index(): string
    {
        $eventModel   = new EventModel();
        $articleModel = new ArticleModel();

        $featured = $eventModel->featured(3);

        if (count($featured) < 3) {
            $existingIds = array_column($featured, 'id');
            $latest      = $eventModel->latestPublished(6);

            foreach ($latest as $event) {
                if (count($featured) >= 3) {
                    break;
                }

                if (! in_array($event['id'], $existingIds, true)) {
                    $featured[] = $event;
                }
            }
        }

        return $this->render('home/index', [
            'featuredEvents' => $featured,
            'galleryEvents'  => $eventModel->latestPublished(6),
            'articles'       => $articleModel->latestPublished(3),
            'title'          => site_setting('meta_title'),
        ]);
    }
}
