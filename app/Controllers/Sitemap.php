<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\EventModel;
use App\Models\PageModel;
use App\Models\PortfolioModel;
use CodeIgniter\HTTP\ResponseInterface;

class Sitemap extends BaseController
{
    public function index(): ResponseInterface
    {
        $urls = [
            ['loc' => site_url('/'), 'priority' => '1.0'],
            ['loc' => site_url('event'), 'priority' => '0.9'],
            ['loc' => site_url('artikel'), 'priority' => '0.8'],
            ['loc' => site_url('portofolio'), 'priority' => '0.8'],
            ['loc' => site_url('tentang'), 'priority' => '0.6'],
            ['loc' => site_url('kontak'), 'priority' => '0.7'],
        ];

        foreach ((new EventModel())->where('status', 'published')->findAll() as $event) {
            $urls[] = ['loc' => site_url('event/' . $event['slug']), 'priority' => '0.8'];
        }

        foreach ((new ArticleModel())->where('status', 'published')->findAll() as $article) {
            $urls[] = ['loc' => site_url('artikel/' . $article['slug']), 'priority' => '0.7'];
        }

        foreach ((new PortfolioModel())->where('status', 'published')->findAll() as $portfolio) {
            $urls[] = ['loc' => site_url('portofolio/' . $portfolio['slug']), 'priority' => '0.7'];
        }

        foreach ((new PageModel())->where('status', 'published')->findAll() as $page) {
            $url = $page['slug'] === 'tentang-kami' ? site_url('tentang') : site_url('halaman/' . $page['slug']);
            $urls[] = ['loc' => $url, 'priority' => '0.5'];
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $loc = htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= "\t<url><loc>" . $loc . '</loc><priority>' . $url['priority'] . "</priority></url>\n";
        }

        $xml .= '</urlset>';

        return $this->response
            ->setContentType('application/xml')
            ->setBody($xml);
    }

    public function robots(): ResponseInterface
    {
        $body = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /admin/\n\n"
            . 'Sitemap: ' . site_url('sitemap.xml') . "\n";

        return $this->response
            ->setContentType('text/plain')
            ->setBody($body);
    }
}
