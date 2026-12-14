<?php

namespace App\Controllers;

use App\Models\PageModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * @var list<string>
     */
    protected $helpers = ['url', 'form', 'text', 'site', 'icon'];

    /**
     * @var array<string, string>
     */
    protected array $site = [];

    /**
     * @var list<array<string, mixed>>|null
     */
    private ?array $cachedFooterPages = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);

        $this->site = site_settings();
    }

    /**
     * Render a public page with shared meta data.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): string
    {
        $this->cachedFooterPages ??= (new PageModel())->footerPages();

        $defaults = [
            'title'           => site_setting('meta_title', site_setting('site_name') . ' — Outdoor Event & Adventure'),
            'metaDescription' => site_setting('meta_description'),
            'metaKeywords'    => site_setting('meta_keywords'),
            'ogImage'         => site_setting('hero_image') ?: 'assets/img/placeholder.svg',
            'canonical'       => current_url(),
            'robots'          => 'index, follow',
            'bodyClass'       => '',
            'site'            => $this->site,
            'footerPages'     => $this->cachedFooterPages,
        ];

        return view($view, array_merge($defaults, $data));
    }
}
